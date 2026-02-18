<!-- Cookie Policy Banner -->
<div id="cookieConsent" style="position: fixed; bottom: 0; left: 0; right: 0; background-color: rgba(0,0,0,0.85); color: #fff; padding: 15px; text-align: center; z-index: 9999; display: none;">
  <p style="margin: 0; font-size: 0.9rem;">
    We use cookies to enhance your experience, analyze website traffic, track user interactions, and support our appointment scheduling services. This helps us deliver personalized content and improve our services. By clicking <strong>"Accept"</strong>, you consent to our use of cookies in accordance with our <a href="privacy_policy.php" style="color: #ffc107; text-decoration: underline;">Cookie Policy</a>. If you do not accept, you can continue browsing, though some features may not work as intended.
  </p>
  <button id="acceptCookies" style="margin-top: 10px; padding: 8px 15px; background-color: #007bff; border: none; color: #fff; cursor: pointer; border-radius: 4px;">Accept</button>
</div>

<script>
(function() {
    // Function to set a cookie
    function setCookie(name, value, days) {
        var expires = "";
        if (days) {
            var date = new Date();
            date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
            expires = "; expires=" + date.toUTCString();
        }
        document.cookie = name + "=" + (value || "") + expires + "; path=/";
    }

    // Function to get a cookie by name
    function getCookie(name) {
        var nameEQ = name + "=";
        var ca = document.cookie.split(';');
        for (var i = 0; i < ca.length; i++) {
            var c = ca[i];
            while (c.charAt(0) === ' ') c = c.substring(1, c.length);
            if (c.indexOf(nameEQ) === 0) return c.substring(nameEQ.length, c.length);
        }
        return null;
    }

    // Check if the cookie has already been accepted
    var cookieConsentBanner = document.getElementById("cookieConsent");
    if (!getCookie("cookiesAccepted")) {
        // Show the banner if the cookie is not set
        cookieConsentBanner.style.display = "block";
    }

    // When the user clicks "Accept", set a cookie and hide the banner
    document.getElementById("acceptCookies").addEventListener("click", function() {
        setCookie("cookiesAccepted", "true", 30); // Banner won't reappear for 30 days
        cookieConsentBanner.style.display = "none";
    });
})();
</script>
