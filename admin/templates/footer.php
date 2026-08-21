  </main>
  <footer>
    <!-- place footer here -->
  </footer>

  <!-- Bootstrap 5.3.3 bundle (incluye Popper) -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz"
    crossorigin="anonymous"></script>

  <script>
    $(document).ready(function(){
      if ($.fn && $.fn.DataTable) {
        $('table').DataTable({
          "pageLength": 5,
          "lengthMenu": [[5, 10, 25, -1], [5, 10, 25, "Todos"]],
          "language": {
            "url": "https://cdn.datatables.net/plug-ins/1.13.6/i18n/es-MX.json"
          }
        });
      }
    });
  </script>
</body>
</html>
