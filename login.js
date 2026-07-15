const formLogin = document.getElementById("formLogin");
const alertBox = document.getElementById("alert");

formLogin.addEventListener("submit", async function (e) {
    e.preventDefault();

    const username = document.getElementById("username").value;
    const password = document.getElementById("password").value;

    const formData = new FormData();
    formData.append("username", username);
    formData.append("password", password);

    try {
        const response = await fetch("login.php", {
            method: "POST",
            body: formData
        });

        const hasil = await response.json();

        if (hasil.status === "success") {
            localStorage.setItem("token_toko", hasil.token);
            window.location.href = "index.html";
        } else {
            alertBox.innerHTML = hasil.message;
            alertBox.className = "mt-5 text-center font-semibold rounded-xl p-3 bg-red-100 text-red-700";
            alertBox.classList.remove("hidden");
        }

    } catch (error) {
        alertBox.innerHTML = "Login gagal";
        alertBox.className = "mt-5 text-center font-semibold rounded-xl p-3 bg-red-100 text-red-700";
        alertBox.classList.remove("hidden");
        console.log(error);
    }
});