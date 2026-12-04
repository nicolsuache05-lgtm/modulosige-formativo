<style>
    .sena-pagination-wrap {
        padding: 14px 20px;
        border-top: 1px solid #E2E8F0;
        background: #FFFFFF;
        width: 100%;
        box-sizing: border-box;
    }

    .sena-pagination-container {
        display: flex;
        align-items: center;
        justify-content: space-between;
        width: 100%;
        flex-wrap: wrap;
        gap: 12px;
        padding: 4px 2px;
        box-sizing: border-box;
    }

    .sena-pagination-info {
        font-size: 13px;
        color: #64748B;
        display: flex;
        align-items: center;
        gap: 5px;
        white-space: nowrap;
        font-family: inherit;
    }

    .sena-pagination-info .sena-count-highlight {
        color: #0F172A;
        font-weight: 700;
        background: #F1F5F9;
        padding: 2px 7px;
        border-radius: 6px;
        border: 1px solid #E2E8F0;
        font-size: 12.5px;
    }

    .sena-pagination-nav {
        display: inline-flex;
        align-items: center;
        gap: 5px;
        margin: 0;
        padding: 0;
        list-style: none;
    }

    .sena-page-btn {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 36px;
        height: 36px;
        padding: 0 10px;
        border-radius: 10px;
        font-size: 13px;
        font-weight: 600;
        color: #334155 !important;
        background: #FFFFFF !important;
        border: 1px solid #E2E8F0 !important;
        text-decoration: none !important;
        transition: all 0.2s cubic-bezier(0.4, 0, 0.2, 1);
        cursor: pointer;
        user-select: none;
        box-shadow: 0 1px 2px rgba(0, 0, 0, 0.04);
    }

    .sena-page-btn:hover:not(.sena-page-disabled):not(.sena-page-active) {
        background: #F8FAFC !important;
        color: #39A900 !important;
        border-color: #39A900 !important;
        transform: translateY(-1px);
        box-shadow: 0 3px 8px rgba(57, 169, 0, 0.16);
    }

    .sena-page-active {
        background: linear-gradient(135deg, #001A29 0%, #39A900 100%) !important;
        color: #FFFFFF !important;
        border-color: transparent !important;
        font-weight: 700;
        box-shadow: 0 4px 12px rgba(57, 169, 0, 0.32);
        cursor: default;
    }

    .sena-page-disabled {
        color: #CBD5E1 !important;
        background: #F8FAFC !important;
        border-color: #E2E8F0 !important;
        cursor: not-allowed;
        opacity: 0.6;
        box-shadow: none;
    }

    .sena-page-dots {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        min-width: 28px;
        height: 36px;
        color: #94A3B8;
        font-weight: 700;
        font-size: 14px;
        user-select: none;
    }

    @media (max-width: 640px) {
        .sena-pagination-wrap {
            padding: 12px 14px;
        }

        .sena-pagination-container {
            flex-direction: column;
            justify-content: center;
            align-items: center;
            gap: 10px;
        }

        .sena-pagination-info {
            font-size: 12px;
        }

        .sena-page-btn {
            min-width: 32px;
            height: 32px;
            padding: 0 8px;
            font-size: 12px;
        }
    }
</style>
