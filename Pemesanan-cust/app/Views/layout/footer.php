<footer class="bg-dark text-light py-4 mt-5">
    <div class="container text-center">
        <div class="row">
            <div class="col-md-6">
                <h5>Pondok Santap Kelapa Gading</h5>
                <p>&copy; <?= date('Y') ?> Pondok Santap Kelapa Gading. All rights reserved.</p>
            </div>
            <div class="col-md-6">
                <ul class="list-unstyled">
                    <li><a href="#" class="text-light">About Us</a></li>
                    <li><a href="#" class="text-light">Contact</a></li>
                    <li><a href="#" class="text-light">Privacy Policy</a></li>
                </ul>
            </div>
        </div>
    </div>
</footer>

<style>
    footer {
        background-color: #343a40; /* Dark background */
        color: #ffffff; /* Light text */
    }
    footer a {
        color: #ffffff; /* Ensure footer links are light */
        text-decoration: none;
    }
    footer a:hover {
        color: #ffc107; /* Change link color on hover to a gold shade */
    }
    footer h5 {
        font-weight: bold;
    }
</style>
