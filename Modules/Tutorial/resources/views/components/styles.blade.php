<style>
    /* Tutorial List View Styles */

    .tutorial-card {
        transition: all 0.3s ease;
        background: linear-gradient(135deg, #fb923c 0%, #ea580c 100%);
    }

    .tutorial-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 20px 40px rgba(251,146,60,0.15);
    }

    .tutorial-card-content {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
    }

    .dark .tutorial-card-content {
        background: rgba(17, 24, 39, 0.95);
    }

    /* ORANGE THEME DewaFilament */
    .video-item:hover {
        background: rgba(251, 146, 60, 0.08); /* orange-400 */
    }
    .video-item.active {
        background: linear-gradient(135deg, #fb923c, #ea580c); /* orange-400 to orange-600 */
        color: white;
    }
    .progress-bar {
        background: linear-gradient(90deg, #fb923c, #ea580c); /* orange-400 to orange-600 */
    }
    .video-count-badge {
        background: linear-gradient(45deg, #fb923c, #ea580c);
    }
    .plyr__control--overlaid {
        background: rgba(251, 146, 60, 0.9); /* orange-400 */
    }
    .plyr__control--overlaid:hover {
        background: rgba(234, 88, 12, 1); /* orange-600 */
    }

    .search-container {
        background: #ffffff;
        border: 1px solid #e5e7eb;
        box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1), 0 1px 2px 0 rgba(0, 0, 0, 0.06);
    }

    .glass-effect {
        background: rgba(255, 255, 255, 0.1);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dark .glass-effect {
        background: rgba(0, 0, 0, 0.2);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }


    .video-sidebar {
        max-height: calc(100vh - 200px);
        overflow-y: auto;
    }

    .video-item {
        transition: all 0.2s ease;
    }

    .video-item:hover {
        background: rgba(59, 130, 246, 0.1);
    }

    .video-item.active {
        background: linear-gradient(135deg, #3b82f6, #1d4ed8);
        color: white;
    }

    .video-player-container {
        background: #000;
        border-radius: 12px;
        overflow: hidden;
    }

    .video-player-container .aspect-video {
        position: relative;
        padding-bottom: 56.25%; /* 16:9 aspect ratio */
        height: 0;
        overflow: hidden;
    }

    .video-player-container .aspect-video iframe,
    .video-player-container .aspect-video #youtube-player {
        position: absolute;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
    }

    .progress-bar {
        background: linear-gradient(90deg, #fb923c, #ea580c);
    }

    .glass-panel {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(10px);
        border: 1px solid rgba(255, 255, 255, 0.2);
    }

    .dark .glass-panel {
        background: rgba(17, 24, 39, 0.95);
        border: 1px solid rgba(255, 255, 255, 0.1);
    }

    /* Custom Plyr styling */
    .plyr {
        border-radius: 12px;
    }

    .plyr--video {
        background: #000;
    }

    .plyr__control--overlaid {
        background: rgba(0, 123, 255, 0.8);
    }

    .plyr__control--overlaid:hover {
        background: rgba(0, 123, 255, 1);
    }

    /* Custom scrollbar */
    .video-sidebar::-webkit-scrollbar {
        width: 6px;
    }

    .video-sidebar::-webkit-scrollbar-track {
        background: #f1f5f9;
        border-radius: 3px;
    }

    .video-sidebar::-webkit-scrollbar-thumb {
        background: #cbd5e1;
        border-radius: 3px;
    }

    .video-sidebar::-webkit-scrollbar-thumb:hover {
        background: #94a3b8;
    }

    .dark .video-sidebar::-webkit-scrollbar-track {
        background: #1e293b;
    }

    .dark .video-sidebar::-webkit-scrollbar-thumb {
        background: #475569;
    }

    .dark .video-sidebar::-webkit-scrollbar-thumb:hover {
        background: #64748b;
    }


    /* === Completion Modal === */
    .completion-modal-overlay {
        position: fixed !important;
        inset: 0 !important;
        z-index: 99999 !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        padding: 16px !important;
        background: rgba(0,0,0,0.85) !important;
        backdrop-filter: blur(4px) !important;
    }
    .completion-modal-card {
        background: #ffffff !important;
        border-radius: 20px !important;
        padding: 40px 32px !important;
        max-width: 420px !important;
        width: 100% !important;
        text-align: center !important;
        box-shadow: 0 25px 60px rgba(0,0,0,0.5) !important;
    }
    .completion-modal-icon {
        width: 80px !important;
        height: 80px !important;
        background: #fff7ed !important;
        border-radius: 50% !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        margin: 0 auto 20px !important;
    }
    .completion-modal-title {
        font-size: 1.5rem !important;
        font-weight: 700 !important;
        color: #111827 !important;
        margin: 0 0 10px !important;
    }
    .completion-modal-desc {
        font-size: 0.9375rem !important;
        color: #4b5563 !important;
        margin: 0 0 28px !important;
        line-height: 1.6 !important;
    }
    .completion-modal-btn-primary {
        width: 100% !important;
        background: #ea580c !important;
        color: #ffffff !important;
        font-weight: 700 !important;
        font-size: 1rem !important;
        padding: 14px 20px !important;
        border-radius: 12px !important;
        border: none !important;
        cursor: pointer !important;
        display: flex !important;
        align-items: center !important;
        justify-content: center !important;
        gap: 8px !important;
        margin-bottom: 12px !important;
        box-shadow: 0 4px 15px rgba(234,88,12,0.35) !important;
        text-decoration: none !important;
    }
    .completion-modal-btn-primary:hover {
        background: #c2410c !important;
        color: #ffffff !important;
    }
    .completion-modal-btn-primary span,
    .completion-modal-btn-primary svg {
        color: #ffffff !important;
        fill: none !important;
        stroke: #ffffff !important;
    }
    .completion-modal-btn-secondary {
        width: 100% !important;
        background: transparent !important;
        color: #6b7280 !important;
        font-size: 0.875rem !important;
        font-weight: 500 !important;
        padding: 10px !important;
        border: none !important;
        cursor: pointer !important;
        border-radius: 8px !important;
    }
    .completion-modal-btn-secondary:hover {
        color: #374151 !important;
    }
</style>