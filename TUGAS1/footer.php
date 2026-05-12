<?php
// footer.php — 12 Grid, Bootstrap Alerts
?>

    </div><!-- /.main-area -->
</div><!-- /.wrapper (row) END -->

<!-- ==============================
     FOOTER — 12 Grid (Alerts)
     ============================== -->
<footer>
    <div class="container">
        <div class="alert-footer">
            <i class="fa fa-circle-info me-2" style="color:var(--accent)"></i>
            &copy; <?= date('Y') ?> &mdash; <strong>Portfolio Revana</strong>.
            Dibuat dengan <i class="fa fa-heart" style="color:var(--accent)"></i> menggunakan
            <strong>PHP</strong>, <strong>Bootstrap 5</strong> &amp; <strong>MySQL</strong>.
        </div>
    </div>
</footer>
<!-- END FOOTER -->

<!-- Bootstrap 5 JS Bundle -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<!-- Custom JS -->
<script src="js/script.js"></script>

<!-- Scroll to Top Button -->
<button id="scrollTop" style="display:none; position:fixed; bottom:2rem; right:2rem; z-index:9999;
    width:44px; height:44px; border-radius:50%; border:none; background:var(--accent); color:#fff;
    font-size:1rem; cursor:pointer; box-shadow:0 4px 15px rgba(233,69,96,.4);"
    title="Scroll ke atas">
    <i class="fa fa-arrow-up"></i>
</button>

</body>
</html>
