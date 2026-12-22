<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Delivery Man Sign Up - Threaded Stories</title>

    <link rel="stylesheet" href="deliverymansignup.css">
    <script src="deliverymansignup.js" defer></script>
</head>

<body>

    <div class="signup-container">

        <!-- Logo Section -->
        <header class="header">
            <div class="logo">T</div>
            <div class="brand">
                <h3>THREADED STORIES</h3>
                <p>WEAR YOUR PASSION</p>
            </div>
        </header>

        <hr>

        <!-- Title Section -->
        <section class="intro">
            <p class="small-title">ON THE MOVE</p>
            <h1>Delivery Man Sign Up</h1>
            <p class="description">
                Bring the game to their doorstep.
                Join our delivery team in Dhaka.
            </p>
        </section>

        <!-- Signup Form -->
        <form id="signupForm" action="process.php" method="POST">

            <!-- Personal Details -->
            <p class="section-title">PERSONAL DETAILS</p>

            <label for="name">Full Name</label>
            <input type="text" id="name" name="name"
                placeholder="Enter your full name" required>

            <label for="phone">Phone Number</label>
            <input type="tel" id="phone" name="phone"
                placeholder="01XXXXXXXXX" required>

            <label for="gender">Gender</label>
            <select id="gender" name="gender" required>
                <option value="">Select gender</option>
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                <option value="Other">Other</option>
            </select>

            <label for="email">Email</label>
            <input type="email" id="email" name="email"
                placeholder="name@example.com" required>

            <!-- Identity and Location -->
            <p class="section-title">IDENTITY &amp; LOCATION</p>

            <label for="address">Present Address</label>
            <textarea id="address" name="address"
                placeholder="House, road, area, city &amp; postcode" required></textarea>

            <label for="nid">NID Number</label>
            <input type="text" id="nid" name="nid"
                placeholder="10, 13 or 17 digits" required>

            <label for="blood">Blood Group</label>
            <select id="blood" name="blood" required>
                <option value="">Select blood group</option>
                <option value="O+">O+</option>
                <option value="O-">O-</option>
                <option value="A+">A+</option>
                <option value="A-">A-</option>
                <option value="B+">B+</option>
                <option value="B-">B-</option>
                <option value="AB+">AB+</option>
                <option value="AB-">AB-</option>
            </select>

            <label for="area">Operating Area</label>
            <select id="area" name="area" required>
                <option value="">Select operating area</option>
                <option value="Bashundhara &amp; Uttara">Bashundhara &amp; Uttara</option>
                <option value="Mirpur">Mirpur</option>
                <option value="Dhanmondi">Dhanmondi</option>
                <option value="Banani &amp; Gulshan">Banani &amp; Gulshan</option>
                <option value="Mohammadpur">Mohammadpur</option>
                <option value="Motijheel">Motijheel</option>
            </select>

            <!-- Vehicle Details -->
            <p class="section-title">VEHICLE DETAILS</p>

            <label for="vehicle">Vehicle Type</label>
            <select id="vehicle" name="vehicle" required>
                <option value="">Select vehicle</option>
                <option value="cycle">Cycle</option>
                <option value="bike">Bike</option>
            </select>

            <!-- Bike Details (shown only for Bike) -->
            <div id="bikeDetails" style="display: none;">
                <p class="success-text">✓ Required for Bike</p>

                <label for="bikeName">Bike Name</label>
                <input type="text" id="bikeName" name="bikeName"
                    placeholder="e.g. Bajaj Discover 125">

                <label for="bikeNumber">Bike Registration Number</label>
                <input type="text" id="bikeNumber" name="bikeNumber"
                    placeholder="Dhaka Metro-L-11-1229">
            </div>

            <!-- Security Section -->
            <p class="section-title security-title">SECURITY</p>

            <label for="password">Password</label>
            <div class="password-box">
                <input type="password" id="password" name="password"
                    placeholder="Enter password" required>
                <button type="button"
                    onclick="togglePassword('password', this)">
                    👁
                </button>
            </div>

            <p class="hint">Use at least 8 characters.</p>

            <label for="confirmPassword">Confirm Password</label>
            <div class="password-box">
                <input type="password" id="confirmPassword" name="confirmPassword"
                    placeholder="Confirm password" required>
                <button type="button"
                    onclick="togglePassword('confirmPassword', this)">
                    👁
                </button>
            </div>

            <!-- Terms -->
            <p class="terms">
                By signing up, you agree to our
                <a href="#">Terms of Service</a> and
                <a href="#">Privacy Policy</a>.
            </p>

            <!-- Signup Button -->
            <button type="submit" class="signup-btn">
                SIGN UP AS DELIVERY MAN <span>→</span>
            </button>

        </form>

        <!-- Login Link -->
        <div class="login-link">
            Already part of the club?
            <a href="../../Rafi/signin.html">Log in</a>
        </div>

    </div>

</body>
</html>
