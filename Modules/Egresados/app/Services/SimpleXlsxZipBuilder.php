<?php

namespace Modules\Egresados\Services;

/**
 * Construye archivos ZIP binarios (Office OpenXML .xlsx) en memoria
 * sin depender de la extensión PHP ext-zip (ZipArchive).
 */
class SimpleXlsxZipBuilder
{
    /** @var array<string, string> */
    private array $entries = [];

    /**
     * Agrega o sobrescribe un archivo dentro del paquete ZIP.
     */
    public function addFromString(string $path, string $content): self
    {
        $normalizedPath = ltrim(str_replace('\\', '/', $path), '/');
        $this->entries[$normalizedPath] = $content;
        return $this;
    }

    /**
     * Genera y retorna el contenido binario completo del archivo ZIP.
     */
    public function build(): string
    {
        $localData = '';
        $centralDir = '';
        $offset = 0;

        $dosDatetime = self::currentDosDateTime();
        $canDeflate = function_exists('gzdeflate');

        foreach ($this->entries as $name => $data) {
            $uLen = strlen($data);
            $crc = crc32($data) & 0xFFFFFFFF;

            $method = 0;
            $compressed = $data;
            if ($canDeflate) {
                $deflated = gzdeflate($data, 6);
                if ($deflated !== false) {
                    $method = 8;
                    $compressed = $deflated;
                }
            }

            $cLen = strlen($compressed);
            $nameLen = strlen($name);

            // Local file header (PK\x03\x04)
            $localHeader = pack(
                'VvvvvvVVVvv',
                0x04034B50,
                20,
                0,
                $method,
                $dosDatetime['time'],
                $dosDatetime['date'],
                $crc,
                $cLen,
                $uLen,
                $nameLen,
                0
            );

            $localData .= $localHeader . $name . $compressed;

            // Central directory file header (PK\x01\x02)
            $centralDir .= pack(
                'VvvvvvvVVVvvvvvVV',
                0x02014B50,
                20,
                20,
                0,
                $method,
                $dosDatetime['time'],
                $dosDatetime['date'],
                $crc,
                $cLen,
                $uLen,
                $nameLen,
                0,
                0,
                0,
                0,
                0,
                $offset
            ) . $name;

            $offset += strlen($localHeader) + $nameLen + $cLen;
        }

        $count = count($this->entries);
        $cdSize = strlen($centralDir);

        // End of central directory record (PK\x05\x06)
        $eocd = pack(
            'VvvvvVVv',
            0x06054B50,
            0,
            0,
            $count,
            $count,
            $cdSize,
            $offset,
            0
        );

        return $localData . $centralDir . $eocd;
    }

    /**
     * Genera un archivo ZIP a partir de un mapa [ruta => contenidoXML].
     *
     * @param array<string, string> $entries
     */
    public static function buildFromArray(array $entries): string
    {
        $builder = new self();
        foreach ($entries as $path => $content) {
            $builder->addFromString($path, $content);
        }
        return $builder->build();
    }

    /**
     * Convierte la hora actual a formato fecha/hora MS-DOS requerido por ZIP.
     *
     * @return array{time: int, date: int}
     */
    private static function currentDosDateTime(): array
    {
        $now = getdate();
        $year = max(1980, (int) $now['year']);

        $dosTime = (($now['hours'] & 0x1F) << 11)
            | (($now['minutes'] & 0x3F) << 5)
            | (((int) floor($now['seconds'] / 2)) & 0x1F);

        $dosDate = ((($year - 1980) & 0x7F) << 9)
            | (($now['mon'] & 0x0F) << 5)
            | ($now['mday'] & 0x1F);

        return [
            'time' => $dosTime,
            'date' => $dosDate,
        ];
    }
}
