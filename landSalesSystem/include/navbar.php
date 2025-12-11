<div class="navbar">
    <div class="icon">
        <h2 class="logo">LaNdZZ...</h2>
    </div>

    <div class="menu">
        <ul>
            <li><a href="home.html">HOME</a></li>
            <li><a href="about.html">ABOUT</a></li>
            <li><a href="gallery.html">GALLERY</a></li>
            <li><a href="listing.html">LISTING</a></li>
            <li><a href="contact.html">CONTACT</a></li>
        </ul>
    </div>

    <div class="search">
        <input class="srch" type="search" name="" placeholder="Type To text">
        <a href="#"><button class="btn">Search</button></a>
        <?php

        if (isset($_SESSION['buyer']) || isset($_SESSION['owner'])) {
            ?>
            <a href="./processes/destroy.php?sess=des" style="margin-left: 10px;"><button class="btn">Logout</button></a>
            <?php
        }
        ?>
    </div>
</div>