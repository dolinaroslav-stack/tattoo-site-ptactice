</main>
<footer class="bottom">
    <div class="foot-col">
        <span class="foot-title"><?= h(STUDIO_NAME) ?></span>
        <span><?= h(ADDRESS) ?></span>
        <span><?= h(METRO) ?></span>
    </div>
    <div class="foot-col">
        <span><a href="tel:<?= h(PHONE_TEL) ?>"><?= h(PHONE) ?></a></span>
        <span><?= h(HOURS) ?></span>
    </div>
    <div class="foot-col">
        <span><a href="<?= h(TG_URL) ?>" target="_blank" rel="noopener">telegram</a> · <a href="<?= h(INST_URL) ?>" target="_blank" rel="noopener">instagram</a></span>
        <span>&copy; <?= date('Y') ?> <?= h(MASTER_NAME) ?></span>
    </div>
</footer>
<script src="<?= $base ?>assets/app.js"></script>
</body>
</html>
