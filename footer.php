<!-- Close the RTL wrapper before WordPress outputs footer scripts. -->
</div>
<script>
// Keep the navigation accessible on all templates, including WordPress search results.
const menuToggle = document.querySelector('.menu-toggle');
menuToggle.addEventListener('click', () => {
    menuToggle.setAttribute('aria-expanded', menuToggle.getAttribute('aria-expanded') !== 'true');
});
document.querySelector('.site-header').addEventListener('keydown', event => {
    if (event.key === 'Escape' && menuToggle.getAttribute('aria-expanded') === 'true') {
        menuToggle.setAttribute('aria-expanded', 'false');
        menuToggle.focus();
    }
});
</script>
<?php wp_footer(); ?>
</body>
</html>
