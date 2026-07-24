// Wait until the whole page has loaded before running this code
document.addEventListener("DOMContentLoaded", () => {
    const menuToggle = document.querySelector(".menu-toggle");// ----- MOBILE MENU (hamburger icon) ----
    const navLinks = document.querySelector(".nav-links");

    if (menuToggle && navLinks) {// When the menu icon is clicked, show/hide the navigation links (for mobile view)
        menuToggle.addEventListener("click", () => {
            navLinks.classList.toggle("open");
        });
    }
// ----- SEAT SELECTION LOGIC (seat-selection.php page) -----
    const seatForm = document.getElementById("seatForm");
// Only run this code if we are actually on the seat selection page
    if (seatForm) {
        // Get every seat button that is NOT already booked (booked seats can't be clicked)
        const seatButtons = seatForm.querySelectorAll(".seat:not(.booked)");
        // These are the elements that show the result to the user
        const selectedSeatsInput = document.getElementById("selectedSeatsInput");
        const selectedSeatsText = document.getElementById("selectedSeatsText");
        const totalPriceText = document.getElementById("totalPrice");
        const seatsContainer = seatForm.querySelector(".seats");

        const price = Number(seatsContainer?.dataset.price || 0);
        let selectedSeats = [];

        // Updates the seat list, the total price, and the hidden form field
        // This runs every time the user selects or unselects a seat
        function updateSummary() {
            selectedSeatsInput.value = selectedSeats.join(",");
            selectedSeatsText.textContent = selectedSeats.length ? selectedSeats.join(", ") : "None";
            totalPriceText.textContent = "Rs. " + (selectedSeats.length * price).toFixed(2);
        }
        // Add a click event to every available seat butto
        seatButtons.forEach(button => {
            button.addEventListener("click", () => {
                const seat = button.dataset.seat;

                if (selectedSeats.includes(seat)) {
                    // Seat was already selected -> clicking again removes it (deselect)
                    selectedSeats = selectedSeats.filter(item => item !== seat);
                    button.classList.remove("selected");
                } else {
                    // Seat was not selected -> clicking adds it (select)
                    selectedSeats.push(seat);
                    button.classList.add("selected");
                }

                updateSummary();
            });
        });
// Stop the form from submitting if the user didn't pick any seat
        seatForm.addEventListener("submit", event => {
            if (selectedSeats.length === 0) {
                event.preventDefault();
                alert("Please select at least one seat.");
            }
        });

        updateSummary();
    }
});