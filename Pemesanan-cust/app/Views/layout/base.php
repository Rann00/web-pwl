<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Sistem Pemesanan Makanan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
      @media (max-width: 767.98px) {
        .custom-class {
            font-size: 14px;
        }
    }
      /* Custom CSS for elegant and larger navbar */
      .navbar-custom {
        background-color: rgba(255, 211, 7, 0.8); /* Hitam transparan */
        backdrop-filter: blur(10px); /* Blur background */
        font-size: 1.2rem; /* Memperbesar ukuran font */
      }
      .navbar-custom .nav-link {
        color: rgba(0, 0, 0, 0.8); /* Warna abu-abu */
        padding: 0.75rem 1.5rem; /* Memperbesar padding */
      }
      .navbar-custom .nav-link:hover {
        color: #fff; /* Warna putih saat hover */
      }
      .navbar-custom .navbar-brand {
        color: #fff; /* Warna putih untuk brand */
        font-size: 1.5rem; /* Memperbesar ukuran font brand */
        padding: 0.75rem 1.5rem; /* Memperbesar padding */
      }
      .navbar-custom .navbar-brand img {
        max-height: 50px;
        margin-right: 10px;
        border-radius: 50%; /* Membuat gambar menjadi bulat */
      }
      .navbar-custom .navbar-toggler {
        border-color: rgba(255, 255, 255, 0.1); /* Border putih transparan */
      }
      .navbar-custom .navbar-toggler-icon {
        width: 1.5em; /* Memperbesar ukuran icon toggle */
        height: 1.5em;
      }

      /* Custom CSS for cards */
      .card-custom {
        border: none;
        border-radius: 40px;
        overflow: hidden;
        box-shadow: 0 26px 30px rgba(0, 0, 0, 0.1);
        transition: transform 0.2s;
      }
      .card-custom:hover {
        transform: scale(1.05);
      }
      .card-custom img {
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
        height: 200px;
        object-fit: cover;
      }
      .card-custom .card-body {
        text-align: center;
        background-color:#FFFFFF;
      }
      .card-custom .card-title {
        font-size: 1.25rem;
        font-weight: bold;
      }
      .card-custom .card-text {
        font-size: 1rem;
        color: #000;
      }
      .btn-primary {
        background-color: #333;
        border-color: #333;
      }
      .btn-primary:hover {
        background-color: #555;
        border-color: #555;
      }
      .container {
        max-width: 800px;
        margin: auto;
      }
      .card-custom {
        margin: 20px 0;
      }
      .table-responsive {
        background-color: #f8f9fa;
        padding: 20px;
        border-radius: 10px;
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
    }
    .table thead th {
        background-color: #343a40;
        color: white;
        border: none;
    }

    .table tbody tr:hover {
        background-color: #f1f1f1;
    }

    .btn {
        margin: 10px 5px;
    }

    .form-check-input {
        margin: 0;
    }
    .input-group {
    display: flex;
    align-items: center;
}

.input-number {
    width: 60px;
    text-align: center;
}

.btn-number {
    width: 30px;
    height: 30px;
    padding: 0;
    font-size: 14px;
    line-height: 1.5;
    border-radius: 0.25rem;
    border: 1px solid #ced4da;
}

.btn-number:hover {
    background-color: #e9ecef;
}
body {
        background-color: #FFFFFF; /* Warna background hitam */
        color: #000; /* Warna teks putih */
    }
  </style>
  </head>
  <body>
    <?= $this->include('layout/navbar') ?>
    <?= $this->include('layout/header') ?>
    <?= $this->renderSection('content') ?>
    <?= $this->include('layout/footer') ?>
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
  <script>
    document.addEventListener('DOMContentLoaded', function() {
    // Handle plus and minus buttons
    const buttons = document.querySelectorAll('.btn-number');
    buttons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            const fieldName = this.getAttribute('data-field');
            const type = this.getAttribute('data-type');
            const input = document.getElementById(fieldName);
            const currentVal = parseInt(input.value);

            if (!isNaN(currentVal)) {
                if (type === 'minus') {
                    if (currentVal > input.getAttribute('min')) {
                        input.value = currentVal - 1;
                    }
                    if (parseInt(input.value) == input.getAttribute('min')) {
                        this.setAttribute('disabled', true);
                    }
                } else if (type === 'plus') {
                    if (currentVal < input.getAttribute('max')) {
                        input.value = currentVal + 1;
                    }
                    if (parseInt(input.value) == input.getAttribute('max')) {
                        this.setAttribute('disabled', true);
                    }
                }
            } else {
                input.value = 1;
            }
        });
    });

    // Select All Checkbox
    const selectAllCheckbox = document.getElementById('select_all');
    if (selectAllCheckbox) {
        selectAllCheckbox.addEventListener('click', function() {
            const itemCheckboxes = document.querySelectorAll('.item_checkbox');
            itemCheckboxes.forEach(checkbox => {
                checkbox.checked = this.checked;
            });
        });
    }
});
  </script>
  </body>
</html>
