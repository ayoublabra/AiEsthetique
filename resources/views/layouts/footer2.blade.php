<style>
    .footer {
        background: #0f1115;
        color: #ccc;
        padding: 40px 60px;
        font-size: 14px;
    }

    .footer-container {
        max-width: 1200px;
        margin: auto;
    }

    /* TOP LINKS */
    .footer-links {
        display: flex;
        flex-wrap: wrap;
        gap: 25px;
        margin-bottom: 25px;
    }

    .footer-links a {
        color: #ccc;
        text-decoration: none;
        transition: 0.3s;
    }

    .footer-links a:hover {
        color: #fff;
    }

    /* LINE */
    .footer hr {
        border: none;
        border-top: 1px solid #222;
        margin: 20px 0;
    }

    /* BOTTOM */
    .footer-bottom {
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
    }

    /* LEFT */
    .footer-left {
        display: flex;
        align-items: center;
        gap: 15px;
    }

    .logo {
        font-weight: bold;
        font-size: 18px;
        color: #fff;
    }

    /* CENTER */
    .footer-center a {
        color: #888;
        text-decoration: none;
    }

    .footer-center a:hover {
        color: #fff;
    }

    /* RIGHT */
    .footer-right {
        display: flex;
        align-items: center;
        gap: 20px;
    }

    /* APP BUTTONS */
    .apps {
        display: flex;
        gap: 10px;
    }

    .app-btn {
        border: 1px solid #444;
        padding: 8px 14px;
        border-radius: 6px;
        color: #fff;
        text-decoration: none;
        font-size: 13px;
        transition: 0.3s;
    }

    .app-btn:hover {
        background: #222;
    }

    /* SOCIAL */
    .socials {
        display: flex;
        gap: 10px;
    }

    .social {
        width: 35px;
        height: 35px;
        border-radius: 50%;
        background: #222;
        display: flex;
        align-items: center;
        justify-content: center;
        color: #fff;
        text-decoration: none;
        transition: 0.3s;
    }

    .social:hover {
        background: #444;
    }

    /* RESPONSIVE */
    @media (max-width: 768px) {
        .footer {
            padding: 30px 20px;
        }

        .footer-bottom {
            flex-direction: column;
            gap: 20px;
            align-items: flex-start;
        }

        .footer-right {
            flex-direction: column;
            align-items: flex-start;
        }
    }
</style>
<footer class="footer">
    <div class="footer-container">

        <!-- LEFT LINKS -->
        <div class="footer-links">
            <a href="#">Blog</a>
            <a href="#">À propos de nous</a>
            <a href="#">FAQ</a>
            <a href="#">Politique de confidentialité</a>
            <a href="#">Conditions d'utilisation</a>
            <a href="#">Carrières</a>
            <a href="#">Booksy Biz</a>
            <a href="#">Contact</a>
        </div>

        <hr>

        <!-- BOTTOM -->
        <div class="footer-bottom">

            <!-- LEFT -->
            <div class="footer-left">
                <span class="logo">~booksy</span>
                <span class="copyright">
                    © 2026 Booksy Inc. Tous droits réservés
                </span>
            </div>

            <!-- CENTER -->
            <div class="footer-center">
                <a href="#">Basculer vers la vue mobile</a>
            </div>

            <!-- RIGHT -->
            <div class="footer-right">

                <div class="apps">
                    <a href="#" class="app-btn"> App Store</a>
                    <a href="#" class="app-btn">▶ Google Play</a>
                </div>

                <div class="socials">
                    <a href="#" class="social">📷</a>
                    <a href="#" class="social">f</a>
                </div>

            </div>

        </div>

    </div>
</footer>
