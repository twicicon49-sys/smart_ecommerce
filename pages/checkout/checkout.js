// Checkout page client-side validation
document.addEventListener("DOMContentLoaded", function () {
    const checkoutForm = document.getElementById("checkoutForm");
    if (checkoutForm) {
        checkoutForm.addEventListener("submit", function (e) {
            const address = document.getElementById("address").value.trim();
            const paymentMethods = document.getElementsByName("payment_method");
            const errorDiv = document.getElementById("client-error");
            
            let paymentSelected = false;
            for (let i = 0; i < paymentMethods.length; i++) {
                if (paymentMethods[i].checked) {
                    paymentSelected = true;
                    break;
                }
            }

            if (errorDiv) {
                errorDiv.style.display = "none";
                errorDiv.textContent = "";
            }

            if (address === "") {
                e.preventDefault();
                showError("Delivery address is required.");
                return;
            }

            if (!paymentSelected) {
                e.preventDefault();
                showError("Please select a payment method.");
                return;
            }
        });
    }

    function showError(message) {
        const errorDiv = document.getElementById("client-error");
        if (errorDiv) {
            errorDiv.textContent = message;
            errorDiv.style.display = "block";
        }
    }
});
