<!DOCTYPE html>
<html>
<head>
    <title>CarDekho | Find Your Right Car</title>
<link rel="stylesheet" href="style.css">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
</head>

<body>

<!-- HEADER -->
<div class="header">
    <div class="logo">CarDekho</div>
    <ul class="nav">
        <li><a href="#">New Cars</a></li>
        <li><a href="#">Used Cars</a></li>
        <li><a href="#">Reviews</a></li>
    </ul>
</div>

<!-- HERO -->
<div class="hero">
    <img src="https://stimg.cardekho.com/images/uploadimages/1769660039390/1686x548-CD---2026-01-28T174750.233.jpg">

    <div class="hero-text">
        <h1>Find Your Right Car</h1>
        <p>Compare, choose and enquire about the best cars in India</p>
    </div>
</div>

<!-- SEARCHED CARS & FORM -->
<div class="searched-searched">
 <div class="sub-searched">
    <div class="used-cars-section">

    <h2>Get trusted used cars nearby</h2>

    <div class="used-cars-wrapper">

        <div class="cities-grid">
            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Ahmedabad</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Bangalore</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Chennai</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Delhi NCR</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Gurgaon</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Hyderabad</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Jaipur</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Kolkata</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Mumbai</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>New Delhi</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Noida</h4>
            </div>

            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Pune</h4>
            </div>
            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Varanasi</h4>
            </div>
            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Hosur</h4>
            </div>
            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Kanpur</h4>
            </div>
            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Patna</h4>
            </div>
            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Telangana</h4>
            </div>
            <div class="city-card">
                <img src="img/bangalore.svg" alt="">
                <p>Used cars in</p>
                <h4>Karnataka</h4>
            </div>
        </div>
    </div>

</div>

 </div>   
<div class="form-box">
    <h2>Car Enquiry Form</h2>

    <form method="POST" action="submit.php">
        <label>Name</label>
        <input type="text" name="name" required>

        <label>Phone Number</label>
        <input type="text" name="phone" required>

        <label>Email ID</label>
        <input type="email" name="email" required>

        <label>Address</label>
        <textarea name="address" required></textarea>

        <label>Select Car Type</label>
        <div class="checkbox-group">
            <input type="checkbox" name="car_type[]" value="Hatchback"> Hatchback<br>
            <input type="checkbox" name="car_type[]" value="Sedan"> Sedan<br>
            <input type="checkbox" name="car_type[]" value="SUV"> SUV
        </div>

        <button type="submit">Submit Enquiry</button>
    </form>
</div>
</div>

<!-- MOST SEARCHED -->
<div class="most-searched">

    <h2>The most searched cars</h2>

    <ul class="tabs">
        <li class="active">SUV</li>
        <li>Hatchback</li>
        <li>Sedan</li>
        <li>MUV</li>
        <li>Luxury</li>
    </ul>

    <div class="car-list">

        <div class="car-card">
            <img src="img/tata-punch.jpeg" alt="Tata Punch">
            <h3>Tata Punch</h3>
            <p class="price">₹5.60 - 10.55 Lakh*</p>
            <button>View January Offers</button>
        </div>

        <div class="car-card">
            <img src="img/tata-sierra.webp" alt="Tata Sierra">
            <h3>Tata Sierra</h3>
            <p class="price">₹11.49 - 21.29 Lakh*</p>
            <button>View January Offers</button>
        </div>

        <div class="car-card">
            <img src="img/fronx.webp" alt="Maruti Fronx">
            <h3>Maruti FRONX</h3>
            <p class="price">₹6.85 - 11.98 Lakh*</p>
            <button>View January Offers</button>
        </div>

        <div class="car-card">
            <img src="img/seltos.jpeg" alt="Kia Seltos">
            <h3>Kia Seltos</h3>
            <p class="price">₹10.99 - 19.99 Lakh*</p>
            <button>View January Offers</button>
        </div>

    </div>

</div>


<!-- FOOTER -->
<div class="footer">
    © 2026 CarDekho | Assignment Project
</div>

</body>
</html>
