<style>
    /* Navbar Styling */
    .navbar {
        background: white;
        box-shadow: 0px 4px 6px rgba(0, 0, 0, 0.1);
        padding: 10px 15px;
    }

    /* Logo Styling */
    .logo img {
        max-width: 180px; /* Adjust the logo size */
        height: auto;
    }

    /* Flexbox for Proper Alignment */
    .navbar .container-fluid {
        display: flex;
        align-items: center;
        justify-content: space-between;
    }

    /* Navbar Text Links */
    .navbar a {
        font-size: 16px;
        font-weight: bold;
        text-decoration: none;
    }

    /* Responsive Design */
    @media screen and (max-width: 768px) {
        .logo img {
            max-width: 120px; /* Adjust logo size for mobile */
        }

        .navbar a {
            font-size: 14px;
        }
    }
</style>

<!-- Navbar -->
<nav class="navbar navbar-light fixed-top">
    <div class="container-fluid">
        <!-- Logo -->
        <div class="logo">
            <a href="index.php">
                <img src="assets/img/logo.png" alt="Logo">
            </a>
        </div>

        <!-- Contact Link -->
        <div>
            <a href="#" target="_blank" class="text-dark">
                Contact Author: 23/ND/COM/019/022/027/030/033
            </a>
        </div>
    </div>
</nav>
