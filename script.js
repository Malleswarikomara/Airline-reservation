function confirmBooking() {
    // Logic to confirm booking
    window.location.href = 'success.html';
}

document.addEventListener('DOMContentLoaded', function () {
    const seatsContainer = document.querySelector('.seats-container');

    // Number of seats can be adjusted according to the requirement
    const numberOfSeats = 40;

    // Generate seats dynamically
    for (let i = 1; i <= numberOfSeats; i++) {
        const seat = document.createElement('div');
        seat.classList.add('seat');
        seat.innerText = i;
        seat.addEventListener('click', function () {
            seat.classList.toggle('selected');
        });
        seatsContainer.appendChild(seat);
    }
});