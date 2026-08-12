document.addEventListener("DOMContentLoaded", function () {
    const bookButton = document.getElementById("bookButton");
    const closeButton = document.getElementById("closeButton");
    const ticketListDiv = document.getElementById("ticketList");
    const totalTicketsSpan = document.getElementById("totalTickets");
    const totalPriceSpan = document.getElementById("totalPrice");

    let ticketCounts = {}; // เก็บจำนวนตั๋วแต่ละประเภท

    // ปิดหน้าต่างและกลับไปที่หน้าเดิม
    if (closeButton) {
        closeButton.addEventListener("click", function () {
            window.location.href = "../index.php"; // เปลี่ยน URL ตามต้องการ
        });
    }

    function updateSummary() {
        ticketListDiv.innerHTML = ""; // เคลียร์รายการก่อนอัปเดต
        let totalTickets = 0;
        let totalPrice = 0;

        for (let ticketType in ticketCounts) {
            let count = ticketCounts[ticketType].count;
            let price = ticketCounts[ticketType].price;

            if (count > 0) {
                let ticketItem = document.createElement("p");
                ticketItem.innerHTML = `${ticketType} x ${count} - ฿${(price * count).toLocaleString()}`;
                ticketListDiv.appendChild(ticketItem);

                totalTickets += count;
                totalPrice += price * count;
            }
        }

        totalTicketsSpan.textContent = totalTickets;
        totalPriceSpan.textContent = totalPrice.toFixed(2);
        bookButton.disabled = totalTickets === 0;
    }

    // ค้นหาตั๋วทั้งหมดและเพิ่ม event listener
    document.querySelectorAll(".ticket-card").forEach(card => {
        let ticketType = card.querySelector("h4").textContent.trim();
        let ticketPrice = parseFloat(card.dataset.price);
        let maxTickets = parseInt(card.dataset.max);
        let inputField = card.querySelector(".ticketCount");
        let decreaseBtn = card.querySelector(".decrease");
        let increaseBtn = card.querySelector(".increase");

        // เก็บข้อมูลตั๋วไว้
        ticketCounts[ticketType] = { count: 0, price: ticketPrice };

        increaseBtn.addEventListener("click", function () {
            if (ticketCounts[ticketType].count < maxTickets) {
                ticketCounts[ticketType].count++;
                inputField.value = ticketCounts[ticketType].count;
                updateSummary();
            }
        });

        decreaseBtn.addEventListener("click", function () {
            if (ticketCounts[ticketType].count > 0) {
                ticketCounts[ticketType].count--;
                inputField.value = ticketCounts[ticketType].count;
                updateSummary();
            }
        });
    });

    bookButton.addEventListener("click", function () {
    let concertId = this.getAttribute("data-concert-id");
    let ticketData = [];

    for (let ticketType in ticketCounts) {
        if (ticketCounts[ticketType].count > 0) {
            ticketData.push({ ticketType, count: ticketCounts[ticketType].count });
        }
    }

    if (ticketData.length === 0) {
        alert("กรุณาเลือกบัตรก่อนทำการจอง!");
        return;
    }

    fetch("../Booking/process_booking.php", {
        method: "POST",
        headers: { "Content-Type": "application/json" },
        body: JSON.stringify({ concert_id: concertId, tickets: ticketData })
    })
    .then(response => {
        return response.text().then(text => {
            try {
                return JSON.parse(text);
            } catch (error) {
                console.error("Response ไม่ใช่ JSON ที่ถูกต้อง:", text);
                throw new Error("เซิร์ฟเวอร์ตอบกลับข้อมูลที่ไม่ถูกต้อง");
            }
        });
    })
    .then(data => {
        console.log("Response จาก process_booking.php:", data);
        if (data.success) {
            alert("จองบัตรสำเร็จ!");
            window.location.href = data.redirect_url;
        } else {
            alert("เกิดข้อผิดพลาด: " + data.message);
        }
    })
    .catch(error => {
        console.error("เกิดข้อผิดพลาด:", error);
        alert("มีข้อผิดพลาดในการจอง กรุณาลองใหม่!");
    });
});


    updateSummary(); // อัปเดตครั้งแรก
});



document.addEventListener("DOMContentLoaded", function () {
    document.querySelectorAll(".ticket-card").forEach(ticketCard => {
        const decreaseBtn = ticketCard.querySelector(".decrease");
        const increaseBtn = ticketCard.querySelector(".increase");
        const ticketCountInput = ticketCard.querySelector(".ticketCount");

        const maxTickets = parseInt(ticketCard.getAttribute("data-max"), 10);
        const remainingTickets = parseInt(ticketCard.getAttribute("data-remaining"), 10);


        increaseBtn.addEventListener("click", function () {
            let count = parseInt(ticketCountInput.value, 10);
            if (count < maxTickets) {
                ticketCountInput.value = count ;
            }
            toggleButtons();
        });

        decreaseBtn.addEventListener("click", function () {
            let count = parseInt(ticketCountInput.value, 10);
            if (count > 0) {
                ticketCountInput.value = count ;
            }
            toggleButtons();
        });

        function toggleButtons() {
            let count = parseInt(ticketCountInput.value, 10);
            increaseBtn.disabled = count >= maxTickets;
            decreaseBtn.disabled = count <= 0;
        }

        toggleButtons();
    });
});

