document.addEventListener("DOMContentLoaded", () => {
    var form = document.querySelector("form"); // selects your form

    form.addEventListener("submit", function (e) {
        e.preventDefault();

        // Get input values
        var fname = document.querySelector("input[name='firstname']").value;
        var lname = document.querySelector("input[name='lastname']").value;
        var email = document.querySelector("input[type='email']").value;

        // Get selected service(s)
        var services = [];
        document.querySelectorAll("input[name='service']:checked").forEach(cb => {
            services.push(cb.value);
        });

        // Generate username & password
        var username = fname.toLowerCase();
        var password = "123456";

        // Show confirmation
        let message = "Registration Successful!\n\n";
        message += "Name: " + fname + " " + lname + "\n";
        message += "Email: " + email + "\n\n";
        message += "Services: " + (services.length > 0 ? services.join(", ") : "None") + "\n\n";
        message += "Your Username: " + username + "\n";
        message += "Your Password: " + password;

        alert(message);

        // Redirect with query string
        let queryString = "../HTML/show.html?"
            + "fname=" + encodeURIComponent(fname)
            + "&lname=" + encodeURIComponent(lname)
            + "&email=" + encodeURIComponent(email)
            + "&service=" + encodeURIComponent(services.join(", "))
            + "&username=" + encodeURIComponent(username)
            + "&password=" + encodeURIComponent(password);

        window.location.href = queryString;
    });
});

// ------------------ show.html login handling ------------------
document.addEventListener("DOMContentLoaded", () => {
    var urlParams = new URLSearchParams(window.location.search);
    var fname = urlParams.get("fname");
    var lname = urlParams.get("lname");
    var email = urlParams.get("email");
    var service = urlParams.get("service");
    var username = urlParams.get("username");
    var password = urlParams.get("password");

    var correctUser = username;
    var correctPass = password;

    var loginBtn = document.getElementById("loginBtn");
    if (loginBtn) {
        loginBtn.addEventListener("click", () => {
            var inputUser = document.getElementById("checkUser").value;
            var inputPass = document.getElementById("checkPass").value;

            if (inputUser === correctUser && inputPass === correctPass) {
                document.getElementById("details").style.display = "block";
                document.getElementById("name").textContent = fname + " " + lname;
                document.getElementById("email").textContent = email;
                document.getElementById("service").textContent = service;
                document.getElementById("user").textContent = username;
                document.getElementById("pass").textContent = password;
            } else {
                alert("Wrong Username or Password! Try again.");
            }
        });
    }
});
