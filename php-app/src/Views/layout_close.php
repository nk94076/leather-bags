</main>
<?php require __DIR__ . '/partials/footer.php'; ?>
<script src="<?= e(asset_url('js/app.js')) ?>"></script>
<?= get_setting('customCode', [])['footerCode'] ?? '' ?>
</body>
</html>
