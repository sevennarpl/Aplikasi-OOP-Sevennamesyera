
<?php if ($authenticated): ?>
            </main>
        </div>
    </div>
<?php else: ?>
    </main>
<?php endif; ?>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const menuToggle = document.querySelector('.menu-toggle');
    const publicMenu = document.querySelector('.public-menu');

    if (menuToggle && publicMenu) {
        menuToggle.addEventListener('click', function () {
            publicMenu.classList.toggle('active');
        });
    }
});
</script>

</body>
</html>
