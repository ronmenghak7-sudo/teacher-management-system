<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta http-equiv="X-UA-Compatible" content="ie=edge">
  <title>@yield('title')</title>

  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet"
    integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js"
    integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous">
  </script>

  <script>
    /**
         * THEME MANAGER
         * Detects system preference and applies it to the 'auto' state.
         */
        (() => {
            'use strict'
            const getStoredTheme = () => localStorage.getItem('theme')
            const getPreferredTheme = () => {
                const storedTheme = getStoredTheme()
                if (storedTheme) {
                    return storedTheme
                }
                // Return 'dark' if system preference is dark, otherwise 'light'
                return window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'
            }
            const setTheme = theme => {
                if (theme === 'auto') {
                    // Update the actual data-bs-theme to match system
                    document.documentElement.setAttribute('data-bs-theme', (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'))
                } else {
                    document.documentElement.setAttribute('data-bs-theme', theme)
                }
            }
            // Initial application
            setTheme(getPreferredTheme())
            // Listen for system changes (e.g., user toggles Dark Mode in OS settings)
            window.matchMedia('(prefers-color-scheme: dark)').addEventListener('change', () => {
                const storedTheme = getStoredTheme()
                if (storedTheme !== 'light' && storedTheme !== 'dark') {
                    setTheme(getPreferredTheme())
                }
            })
        })()
  </script>
  <!-- sweetalert2-->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.querySelectorAll('.bi-delete').forEach(button => {
      button.addEventListener('click', function (e) {
          let form = this.closest('form');
          Swal.fire({
              title: "តើពិតជាចង់លុបទិន្នន័យមួយនេះមែនទេ?",
              text: "ពេលលុបចេញហើយ មិនអាចសង្រ្គោះទិន្នន័យមកវិញបានទេ",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#d33",
              cancelButtonColor: "#3085d6",
              confirmButtonText: "បញ្ជាក់ការលុប",
              cancelButtonText: "កុំលុប",
          }).then((result) => {
              if (result.isConfirmed) { form.submit();}
          });
      });
  });
  </script>

</head>

<body>

  <div class="container">
    <h1>@yield('title')</h1>

    @yield('content')
  </div>

  <!-- sweetalert2-->
  <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
  <script>
    document.querySelectorAll('.btn-delete').forEach(button => {
      button.addEventListener('click', function (e) {
          let form = this.closest('form');
          Swal.fire({
              title: "តើពិតជាចង់លុបទិន្នន័យមួយនេះមែនទេ?",
              text: "ពេលលុបចេញហើយ មិនអាចសង្រ្គោះទិន្នន័យមកវិញបានទេ",
              icon: "warning",
              showCancelButton: true,
              confirmButtonColor: "#d33",
              cancelButtonColor: "#3085d6",
              confirmButtonText: "បញ្ជាក់ការលុប",
              cancelButtonText: "កុំលុប",
          }).then((result) => {
              if (result.isConfirmed) { form.submit();}
          });
      });
  });
  </script>
  <!-- end of sweetalert2-->

  <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.11.8/dist/umd/popper.min.js"
    integrity="sha384-I7E8VVD/ismYTF4hNIPjVp/Zjvgyol6VFvRkX/vR+Vc4jQkC+hVqc2pM8ODewa9r" crossorigin="anonymous">
  </script>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.min.js"
    integrity="sha384-G/EV+4j2dNv+tEPo3++6LCgdCROaejBqfUeNjuKAiuXbjrxilcCdDz6ZAVfHWe1Y" crossorigin="anonymous">
  </script>
</body>

</html>
