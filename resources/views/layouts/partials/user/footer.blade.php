<style>
    .admin-footer {
        background: white;
        border-top: 1px solid #e9ecef;
        padding: 20px 30px;
        margin-top: auto;
    }

    .footer-content {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 15px;
    }

    .footer-left {
        color: var(--text-muted);
        font-size: 0.9rem;
    }

    .footer-left strong {
        color: var(--primary-dark);
        font-weight: 600;
    }

    .footer-left .heart {
        color: #e74c3c;
        animation: heartbeat 1.5s ease-in-out infinite;
    }

    @keyframes heartbeat {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.1); }
    }

    .footer-right {
        display: flex;
        gap: 20px;
        align-items: center;
    }

    .footer-link {
        color: var(--text-muted);
        text-decoration: none;
        font-size: 0.9rem;
        transition: color 0.3s ease;
    }

    .footer-link:hover {
        color: var(--accent-blue);
    }

    .footer-version {
        background: var(--primary-dark);
        color: white;
        padding: 4px 12px;
        border-radius: 15px;
        font-size: 0.8rem;
        font-weight: 600;
    }
    @media (max-width: 768px) {
        .footer-content {
            flex-direction: column;
            text-align: center;
        }

        .footer-right {
            flex-direction: column;
            gap: 10px;
        }
    }
</style>
<footer class="admin-footer">
    <div class="footer-content">
        <div class="footer-left">
            <p class="mb-0">
                © {{ date('Y') }} <strong>SIPORA</strong> - Sistem Informasi Pembinaan Olahraga. 
                Made with <i class="fas fa-heart heart"></i> by <strong>Tim Developer</strong>
            </p>
        </div>
        <div class="footer-right">
            <a href="#" class="footer-link">
                <i class="fas fa-question-circle"></i> Bantuan
            </a>
            <a href="#" class="footer-link">
                <i class="fas fa-file-alt"></i> Dokumentasi
            </a>
            <a href="#" class="footer-link">
                <i class="fas fa-envelope"></i> Kontak
            </a>
            <span class="footer-version">v1.0.0</span>
        </div>
    </div>
</footer>