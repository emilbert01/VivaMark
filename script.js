/* ══════════════════════════════════════
   VIVAMARK — script.js
   ══════════════════════════════════════ */

/* ── Password toggle — Login & Sign Up ── */
const togglePassword = document.querySelector('#togglePassword');
const passwordInput  = document.querySelector('#password');
const toggleIcon     = document.querySelector('#toggleIcon');

if (togglePassword) {
    togglePassword.addEventListener('click', function () {
        const show = passwordInput.getAttribute('type') === 'password';
        passwordInput.setAttribute('type', show ? 'text' : 'password');
        toggleIcon.classList.toggle('bi-eye');
        toggleIcon.classList.toggle('bi-eye-slash');
    });
}

/* ── Confirm password toggle ── */
const toggleConfirm     = document.querySelector('#toggleConfirm');
const confirmInput      = document.querySelector('#confirmPassword');
const toggleConfirmIcon = document.querySelector('#toggleConfirmIcon');

if (toggleConfirm) {
    toggleConfirm.addEventListener('click', function () {
        const show = confirmInput.getAttribute('type') === 'password';
        confirmInput.setAttribute('type', show ? 'text' : 'password');
        toggleConfirmIcon.classList.toggle('bi-eye');
        toggleConfirmIcon.classList.toggle('bi-eye-slash');
    });
}

/* ── Password strength meter ── */
if (passwordInput) {
    passwordInput.addEventListener('input', function () {
        const val   = this.value;
        const fill  = document.querySelector('#strengthFill');
        const label = document.querySelector('#strengthLabel');
        if (!fill) return;

        let score = 0;
        if (val.length >= 8)          score++;
        if (/[A-Z]/.test(val))        score++;
        if (/[0-9]/.test(val))        score++;
        if (/[^A-Za-z0-9]/.test(val)) score++;

        const levels = [
            { width: '0%',   color: '#e0e0e0', text: ''       },
            { width: '25%',  color: '#e53935', text: 'Weak'   },
            { width: '50%',  color: '#fb8c00', text: 'Fair'   },
            { width: '75%',  color: '#fdd835', text: 'Good'   },
            { width: '100%', color: '#43a047', text: 'Strong' },
        ];

        fill.style.width      = levels[score].width;
        fill.style.background = levels[score].color;
        label.textContent     = levels[score].text;
        label.style.color     = levels[score].color;
    });
}

/* ── Password match checker ── */
if (confirmInput) {
    confirmInput.addEventListener('input', function () {
        const msg = document.querySelector('#matchMsg');
        if (!msg) return;
        if (this.value === '') {
            msg.textContent = '';
            msg.className   = 'match-msg';
        } else if (this.value === passwordInput.value) {
            msg.textContent = '✓ Passwords match';
            msg.className   = 'match-msg match';
        } else {
            msg.textContent = '✗ Passwords do not match';
            msg.className   = 'match-msg no-match';
        }
    });
}

/* ── Auto-calculate age from birthday ── */
const birthdayInput = document.querySelector('#birthday');
const ageInput      = document.querySelector('#age');

if (birthdayInput) {
    birthdayInput.addEventListener('change', function () {
        const today = new Date();
        const birth = new Date(this.value);
        let age = today.getFullYear() - birth.getFullYear();
        const m = today.getMonth() - birth.getMonth();
        if (m < 0 || (m === 0 && today.getDate() < birth.getDate())) age--;
        ageInput.value = age >= 0 ? age : '';
    });
}

/* ══════════════════════════════════════
   MOVIES PAGE — Search & Genre Filter
   ══════════════════════════════════════ */
const searchInput  = document.querySelector('#searchInput');
const genreFilter  = document.querySelector('#genreFilter');
const movieGrid    = document.querySelector('#movieGrid');
const noResults    = document.querySelector('#noResults');

function filterMovies() {
    if (!movieGrid) return;
    const query = searchInput ? searchInput.value.toLowerCase() : '';
    const genre = genreFilter ? genreFilter.value : '';
    const items = movieGrid.querySelectorAll('.movie-item');
    let visible = 0;

    items.forEach(item => {
        const title   = item.querySelector('.movie-title').textContent.toLowerCase();
        const itemGenre = item.dataset.genre || '';
        const matchSearch = title.includes(query);
        const matchGenre  = !genre || itemGenre === genre;

        if (matchSearch && matchGenre) {
            item.style.display = '';
            visible++;
        } else {
            item.style.display = 'none';
        }
    });

    if (noResults) noResults.classList.toggle('d-none', visible > 0);
}

if (searchInput) searchInput.addEventListener('input', filterMovies);
if (genreFilter) genreFilter.addEventListener('change', filterMovies);

/* ══════════════════════════════════════
   MOVIE DETAIL — Date Selector
   ══════════════════════════════════════ */
const dateButtons = document.querySelectorAll('.date-btn');
dateButtons.forEach(btn => {
    btn.addEventListener('click', function () {
        dateButtons.forEach(b => b.classList.remove('active'));
        this.classList.add('active');
    });
});

/* ══════════════════════════════════════
   SEAT SELECTION PAGE
   ══════════════════════════════════════ */
const seatMapEl = document.querySelector('#seatMap');

if (seatMapEl && typeof seatsData !== 'undefined') {
    const PRICE    = 280;
    const CONV_FEE = 15;
    const COLS     = 10;

    let selectedSeats = []; // [{seat_id, seat_number}]

    // Group seats into rows by first letter of seat_number
    const rowMap = {};
    seatsData.forEach(seat => {
        const rowLetter = seat.seat_number.charAt(0);
        if (!rowMap[rowLetter]) rowMap[rowLetter] = [];
        rowMap[rowLetter].push(seat);
    });

    Object.keys(rowMap).sort().forEach(rowLetter => {
        const rowEl = document.createElement('div');
        rowEl.className = 'seat-row';

        const labelEl = document.createElement('span');
        labelEl.className = 'row-label';
        labelEl.textContent = rowLetter;
        rowEl.appendChild(labelEl);

        rowMap[rowLetter].forEach((seatData, idx) => {
            // Add aisle gap after 5th seat
            if (idx === 5) {
                const gap = document.createElement('div');
                gap.className = 'seat-gap';
                rowEl.appendChild(gap);
            }
            const seat = document.createElement('div');
            seat.className = 'seat';
            seat.textContent = seatData.seat_number.substring(1);
            seat.dataset.id     = seatData.seat_id;
            seat.dataset.number = seatData.seat_number;

            if (seatData.booked) {
                seat.classList.add('booked');
            } else {
                seat.addEventListener('click', () => toggleSeat(seat, seatData.seat_id, seatData.seat_number));
            }
            rowEl.appendChild(seat);
        });
        seatMapEl.appendChild(rowEl);
    });

    function toggleSeat(el, seatId, seatNumber) {
        if (el.classList.contains('selected')) {
            el.classList.remove('selected');
            selectedSeats = selectedSeats.filter(s => s.seat_id !== seatId);
        } else {
            el.classList.add('selected');
            selectedSeats.push({ seat_id: seatId, seat_number: seatNumber });
        }
        updateOrderSummary();
    }

    function updateOrderSummary() {
        const count    = selectedSeats.length;
        const subtotal = count * PRICE;
        const fee      = count > 0 ? count * CONV_FEE : 0;
        const total    = subtotal + fee;

        const seatsDisplay   = document.querySelector('#selectedSeatsDisplay');
        const ticketCount    = document.querySelector('#ticketCount');
        const convFeeEl      = document.querySelector('#convFee');
        const totalPriceEl   = document.querySelector('#totalPrice');
        const proceedBtn     = document.querySelector('#proceedBtn');
        const hiddenSeatIds  = document.querySelector('#hiddenSeatIds');
        const hiddenSeatNums = document.querySelector('#hiddenSeatNumbers');
        const hiddenNum      = document.querySelector('#hiddenNumTickets');

        const sortedNumbers = selectedSeats.map(s => s.seat_number).sort();
        const sortedIds     = selectedSeats.map(s => s.seat_id).join(',');

        if (seatsDisplay)   seatsDisplay.textContent  = count > 0 ? sortedNumbers.join(', ') : 'None';
        if (ticketCount)    ticketCount.textContent   = count + ' × ₱' + PRICE.toFixed(2);
        if (convFeeEl)      convFeeEl.textContent     = '₱' + fee.toFixed(2);
        if (totalPriceEl)   totalPriceEl.textContent  = '₱' + total.toFixed(2);
        if (hiddenSeatIds)  hiddenSeatIds.value       = sortedIds;
        if (hiddenSeatNums) hiddenSeatNums.value      = sortedNumbers.join(', ');
        if (hiddenNum)      hiddenNum.value           = count;

        if (proceedBtn) {
            if (count > 0) {
                proceedBtn.style.opacity       = '1';
                proceedBtn.style.pointerEvents = 'auto';
            } else {
                proceedBtn.style.opacity       = '0.4';
                proceedBtn.style.pointerEvents = 'none';
            }
        }
    }
}

/* ══════════════════════════════════════
   BOOKING CONFIRM — Submit
   ══════════════════════════════════════ */
function submitBooking() {
    const modal = document.querySelector('#successModal');
    if (modal) modal.classList.remove('d-none');
}

/* ══════════════════════════════════════
   MY BOOKINGS — Tab Filter
   ══════════════════════════════════════ */
const bookingTabs = document.querySelectorAll('.booking-tab');
const bookingCards = document.querySelectorAll('#bookingList .booking-card');
const emptyState   = document.querySelector('#emptyState');

bookingTabs.forEach(tab => {
    tab.addEventListener('click', function () {
        bookingTabs.forEach(t => t.classList.remove('active'));
        this.classList.add('active');

        const filter  = this.dataset.tab;
        let visible   = 0;

        bookingCards.forEach(card => {
            const status = card.dataset.status;
            if (filter === 'all' || status === filter) {
                card.style.display = '';
                visible++;
            } else {
                card.style.display = 'none';
            }
        });

        if (emptyState) emptyState.classList.toggle('d-none', visible > 0);
    });
});
/* ══════════════════════════════════════
   ADMIN DASHBOARD — Sidebar Toggle
   ══════════════════════════════════════ */
const sidebarToggle = document.querySelector('#sidebarToggle');
const sidebar = document.querySelector('#sidebar');
const dashMain = document.querySelector('.dashboard-main');

if (sidebarToggle && sidebar) {
    sidebarToggle.addEventListener('click', function () {
        if (window.innerWidth <= 768) {
            sidebar.classList.toggle('open');
        } else {
            sidebar.classList.toggle('collapsed');
            dashMain && dashMain.classList.toggle('expanded');
        }
    });
}

/* Admin Movies — Modal helpers */
function openModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.remove('d-none');
}
function closeModal(id) {
    const el = document.getElementById(id);
    if (el) el.classList.add('d-none');
}

/* Admin Movies — Search & Genre filter */
const movieSearch = document.querySelector('#movieSearch');
const movieGenreFilter = document.querySelector('#movieGenreFilter');
const moviesTable = document.querySelector('#moviesTable');

function filterMoviesTable() {
    if (!moviesTable) return;
    const query = movieSearch ? movieSearch.value.toLowerCase() : '';
    const genre = movieGenreFilter ? movieGenreFilter.value.toLowerCase() : '';
    const rows = moviesTable.querySelectorAll('tbody tr');
    rows.forEach(row => {
        const title = row.cells[1] ? row.cells[1].textContent.toLowerCase() : '';
        const rowGenre = row.cells[2] ? row.cells[2].textContent.toLowerCase() : '';
        const matchSearch = title.includes(query);
        const matchGenre = !genre || rowGenre.includes(genre);
        row.style.display = matchSearch && matchGenre ? '' : 'none';
    });
}

if (movieSearch) movieSearch.addEventListener('input', filterMoviesTable);
if (movieGenreFilter) movieGenreFilter.addEventListener('change', filterMoviesTable);