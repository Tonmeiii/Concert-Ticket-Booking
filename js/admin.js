// // img
// function previewImage() {
//     const fileInput = document.getElementById('ticket_imgfile');
//     const preview = document.getElementById('preview');

//     // ตรวจสอบว่าไฟล์ถูกเลือกหรือไม่
//     const file = fileInput.files[0];
//     if (file) {
//         const reader = new FileReader();
        
//         // เมื่ออ่านไฟล์เสร็จจะทำการแสดงผล
//         reader.onload = function(event) {
//             preview.src = event.target.result;
//             preview.style.display = 'block'; // แสดงพรีวิว
//         };

//         reader.readAsDataURL(file); // อ่านไฟล์ภาพเป็น data URL
//     }
// }

function previewAddConcertImage() {
    let file = document.getElementById('add_concert_img').files[0];
    let reader = new FileReader();

    reader.onload = function (e) {
        document.getElementById('addConcertPreview').src = e.target.result;
    }
    if (file) {
        reader.readAsDataURL(file);
    }
}
function previewEditConcertImage() {
    let file = document.getElementById('ticket_imgfile').files[0]; // ดึงไฟล์ใหม่ที่เลือก
    let reader = new FileReader();

    reader.onload = function (e) {
        document.getElementById('previews').src = e.target.result; // เปลี่ยนรูปทันที
    }
    
    if (file) {
        reader.readAsDataURL(file);
    }
}

document.addEventListener("DOMContentLoaded", function () {
    let editButtons = document.querySelectorAll(".poom-edit");

    editButtons.forEach(function (button) {
        button.addEventListener("click", function () {
            // ดึงค่าจาก data-* attributes
            let concertId = this.getAttribute("data-id");
            let concertName = this.getAttribute("data-name");
            let venue = this.getAttribute("data-venue");
            let concertDate = this.getAttribute("data-date");
            let startTime = this.getAttribute("data-Start_time");
            let endTime = this.getAttribute("data-End_time");
            let description = this.getAttribute("data-description");
            let imgPreview = this.getAttribute("data-preview"); // ดึง URL รูป

            // ใส่ค่าลงใน input
            document.getElementById("concert_id").value = concertId;
            document.getElementById("edit_concert_name").value = concertName;
            document.getElementById("edit_venue").value = venue;
            document.getElementById("edit_concert_date").value = concertDate;
            document.getElementById("edit_start_time").value = startTime;
            document.getElementById("edit_end_time").value = endTime;
            document.getElementById("edit_description").value = description;

            // ตั้งค่าให้แสดงรูปเดิมใน Modal
            let previewElement = document.getElementById("previews");
            if (imgPreview && imgPreview !== "null") {
                previewElement.src = imgPreview;
            } else {
                previewElement.src = "default.jpg"; // ถ้าไม่มีรูปให้ใช้ค่าเริ่มต้น
            }
        });
    });
});




// ฟังก์ชันเปิด modal และอัปเดตข้อมูล
document.querySelectorAll('.poom-edit').forEach(button => {
    button.addEventListener('click', function () {
        const concertId = this.getAttribute('data-id');
        const concertName = this.getAttribute('data-name');
        const venue = this.getAttribute('data-venue');
        const concertDate = this.getAttribute('data-date');
        const startTime = this.getAttribute('data-Start_time');
        const endTime = this.getAttribute('data-End_time');
        const description = this.getAttribute('data-description');
        const imagePreview = this.getAttribute('data-preview');

        // ตั้งค่าใน modal
        document.getElementById('concert_id').value = concertId;
        document.getElementById('concert_name').value = concertName;
        document.getElementById('venue').value = venue;
        document.getElementById('concert_date').value = concertDate;
        document.getElementById('Start_time').value = startTime;
        document.getElementById('End_time').value = endTime;
        document.getElementById('description').value = description;

        // อัปเดตการแสดงภาพตัวอย่าง
        const previewElement = document.getElementById('previews');
        if (imagePreview) {
            previewElement.src = imagePreview;
            previewElement.style.display = 'block';
        } else {
            previewElement.style.display = 'none';
        }
    });
});


document.getElementById("addTicketForm").addEventListener("submit", function(event) {
    event.preventDefault();

    let formData = new FormData(this);
    
    console.log("Sending data:", Object.fromEntries(formData.entries())); // ตรวจสอบค่าก่อนส่ง

    fetch('add_ticket.php', {
        method: 'POST',
        body: formData
    })
    .then(response => response.json())
    .then(data => {
        console.log("Response:", data); // แสดงผลลัพธ์ที่ได้จากเซิร์ฟเวอร์
        if (data.status === "success") {
            alert("เพิ่มตั๋วสำเร็จ!");
            location.reload();
        } else {
            alert("เกิดข้อผิดพลาด: " + data.message);
        }
    })
    .catch(error => {
        console.error("Fetch error:", error);
        alert("เกิดข้อผิดพลาดในการเชื่อมต่อเซิร์ฟเวอร์");
    });
});


function openAddTicketModal(concertId) {
    document.getElementById('concert_id_AddTicket').value = concertId;
    

    // ดึงข้อมูลและโหลดตั๋วสำหรับคอนเสิร์ตนี้
    $.ajax({
        url: 'get_tickets.php',  // ไฟล์ PHP ที่ดึงข้อมูลตั๋วสำหรับคอนเสิร์ต
        method: 'GET',
        data: { concert_id: concertId },
        success: function(data) {
            $('#ticket_List').html(data); // ใส่ข้อมูลตั๋วใน Modal
            
        }
    });
    // แสดง Modal
    $('#addTicketModal').modal('show');
    
}


function confirmDelete(concertId) {
    if (confirm("คุณแน่ใจหรือไม่ว่าต้องการลบคอนเสิร์ตนี้?")) {
        fetch('delete_concert.php', {
            method: 'POST',
            headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
            body: 'concert_id=' + concertId
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                alert("ลบข้อมูลสำเร็จ!");
                location.reload(); // รีเฟรชหน้าเมื่อสำเร็จ
            } else {
                alert("เกิดข้อผิดพลาด: " + data.error);
            }
        })
        .catch(error => console.error('Error:', error));
    }
}


function searchConcertsAdmin() {
    let searchValue = document.getElementById("searchInput").value;

    $.ajax({
        url: "search_admin.php", // แก้เป็นไฟล์ PHP ที่ใช้ดึงข้อมูล
        type: "GET",
        data: { search: searchValue },
        success: function(response) {
            $("tbody").html(response);
        }
    });
}

function scrollLeft() {
    document.getElementById('concertSlider').scrollBy({ left: -260, behavior: 'smooth' });
}
function scrollRight() {
    document.getElementById('concertSlider').scrollBy({ left: 260, behavior: 'smooth' });
}

// document.addEventListener("DOMContentLoaded", function () {
//     if (window.location.hash === "#concertTable") {
//         document.getElementById("concertTable").scrollIntoView({ behavior: "smooth" });
//     }
// });


document.addEventListener("DOMContentLoaded", function () {
    const concertTable = document.getElementById("concertTable");

    // ดึงค่าหน้าจาก URL (ถ้ามี)
    const urlParams = new URLSearchParams(window.location.search);
    const currentPage = parseInt(urlParams.get("page")) || 1;

    if (window.location.hash === "#concertTable") {
        setTimeout(() => {
            if (currentPage > 1) {
                // ถ้าอยู่หน้ามากกว่า 1 -> เลื่อนลงไปที่ตาราง
                window.scrollTo({
                    top: concertTable.offsetTop - 200, // -50 เพื่อเลื่อนขึ้นเล็กน้อย
                    behavior: "smooth"
                });
            } else {
                // ถ้าอยู่หน้าแรก -> เลื่อนไปด้านบนสุด
                window.scrollTo({
                    top: 0,
                    behavior: "smooth"
                });
            }
        }, 200); // หน่วงเวลาให้แน่ใจว่าตารางโหลดก่อน
    }
});


document.addEventListener("DOMContentLoaded", function () {
    const searchInput = document.getElementById("searchInput");
    const pagination = document.getElementById("pagination");

    searchInput.addEventListener("input", function () {
        if (searchInput.value.trim() !== "") {
            pagination.style.display = "none"; // ซ่อน pagination
        } else {
            pagination.style.display = "block"; // แสดง pagination เมื่อไม่มีการค้นหา
        }
    });

    // ตรวจสอบ URL ตอนโหลดหน้าใหม่ ถ้ามีการค้นหา pagination จะถูกซ่อน
    const urlParams = new URLSearchParams(window.location.search);
    if (urlParams.get("search")) {
        pagination.style.display = "none";
    }
});