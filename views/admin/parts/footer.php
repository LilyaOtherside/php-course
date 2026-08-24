</main>
<script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js" integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous"></script>
<script src="/assets/libs/bootstrap/js/bootstrap.min.js"></script>
<?php
if (!empty($js)) {
    foreach ($js as $file) {
        echo sprintf(
                "<script src='/assets/js/%s'></script>",
                $file
        );
    }
}
?>
</body>
</html>
