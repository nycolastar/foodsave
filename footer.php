<?php $page = $page ?? basename($_SERVER['SCRIPT_NAME']); ?>

<script src="assets/js/app.js"></script>

<?php if ($page == 'mapa.php') { ?>
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script src="assets/js/mapa.js"></script>
<?php } ?>

</body>
</html>
