<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}"> <!-- CSRF token for Laravel -->
    <title>ร็อคเขาใหญ่ 2025 - เทศกาลดนตรีร็อกสุดยิ่งใหญ่</title>
    <link href="https://fonts.googleapis.com/css2?family=Prompt:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Prompt', sans-serif;
            color: #333;
            line-height: 1.6;
            background: linear-gradient(135deg, #1a1a1a 0%, #3a3a3a 100%);
            overflow-x: hidden;
        }

        /* Header */
        header {
            background: url('https://img5.pic.in.th/file/secure-sv1/Concert.jpg') no-repeat center center/cover;
            height: 70vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            color: #fff;
            text-shadow: 2px 2px 6px rgba(0, 0, 0, 0.7);
        }

        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.6);
        }

        header h1 {
            font-size: 4rem;
            font-weight: 700;
            z-index: 1;
            animation: fadeIn 1.5s ease-in-out;
        }

        header p {
            font-size: 1.5rem;
            margin-top: 1rem;
            z-index: 1;
            animation: fadeIn 2s ease-in-out;
        }

        /* Animations */
        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.03); }
            100% { transform: scale(1); }
        }

        /* Concert Info Section */
        .concert-info {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 2rem;
            text-align: center;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
            animation: fadeIn 1s ease-in-out;
        }

        .concert-info h2 {
            font-size: 2.5rem;
            color: #e63946;
            margin-bottom: 2rem;
        }

        .concert-info p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 1rem;
        }

        .band-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
            gap: 1.5rem;
            padding: 1rem;
            margin-top: 2rem;
        }

        .band-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 1rem;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .band-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .band-card img {
            width: 100%;
            height: 150px;
            object-fit: cover;
            border-radius: 8px;
            margin-bottom: 0.5rem;
        }

        .band-card h3 {
            font-size: 1.2rem;
            color: #333;
            font-weight: 600;
        }

        /* Ticket Selection Section */
        .ticket-selection {
            max-width: 1200px;
            margin: 3rem auto;
            padding: 2rem;
            background: rgba(255, 255, 255, 0.95);
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.2);
        }

        .ticket-selection h2 {
            font-size: 2.5rem;
            color: #e63946;
            margin-bottom: 2rem;
            text-align: center;
        }

        .ticket-options {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
        }

        .ticket-card {
            background: #fff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
            padding: 1.5rem;
            width: 300px;
            text-align: center;
            transition: transform 0.3s ease, box-shadow 0.3s ease;
        }

        .ticket-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.2);
        }

        .ticket-card h3 {
            font-size: 1.5rem;
            color: #333;
            margin-bottom: 1rem;
        }

        .ticket-card p {
            font-size: 1rem;
            color: #555;
            margin-bottom: 1rem;
        }

        .ticket-card .price {
            font-size: 1.5rem;
            font-weight: 700;
            color: #e63946;
            margin-bottom: 1rem;
        }

        .ticket-card button {
            background: linear-gradient(135deg, #e63946, #d00000);
            color: #fff;
            border: none;
            padding: 0.8rem 1.5rem;
            border-radius: 8px;
            font-size: 1rem;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .ticket-card button:hover {
            background: linear-gradient(135deg, #d00000, #e63946);
            transform: translateY(-2px);
        }

        /* Form Section */
        .form-container {
            max-width: 700px;
            margin: 3rem auto;
            padding: 3rem;
            background: linear-gradient(135deg, #ffffff, #f9f9f9);
            border-radius: 20px;
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.15);
            position: relative;
            overflow: hidden;
        }

        .form-container h2 {
            font-size: 2.5rem;
            color: #e63946;
            margin-bottom: 2rem;
            text-align: center;
        }

        .form-group {
            margin-bottom: 2rem;
            position: relative;
        }

        label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
            font-size: 1.1rem;
        }

        input[type="text"],
        input[type="email"],
        input[type="number"],
        input[type="file"] {
            width: 100%;
            padding: 1rem;
            border: 1px solid #ddd;
            border-radius: 10px;
            font-size: 1rem;
            transition: all 0.3s ease;
            background: #fff;
        }

        input:focus {
            outline: none;
            border-color: #e63946;
            box-shadow: 0 0 8px rgba(230, 57, 70, 0.3);
        }

        input[readonly] {
            background-color: #f5f5f5;
            cursor: not-allowed;
        }

        .total-price {
            font-weight: 700;
            color: #e63946;
            font-size: 1.2rem;
        }

        .qr-code {
            display: block;
            margin: 1.5rem auto;
            max-width: 180px;
            border-radius: 12px;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        button[type="submit"] {
            width: 100%;
            padding: 1.2rem;
            background: linear-gradient(135deg, #e63946, #d00000);
            color: #fff;
            border: none;
            border-radius: 12px;
            font-size: 1.3rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        button[type="submit"]:hover {
            background: linear-gradient(135deg, #d00000, #e63946);
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(230, 57, 70, 0.4);
        }

        /* Success and Error Messages */
        .error-message {
            display: none;
            padding: 1.5rem;
            border-radius: 10px;
            text-align: center;
            margin-top: 2rem;
            background: #ffe6e6;
            color: #d32f2f;
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: #fff;
            text-align: center;
            padding: 2rem;
            width: 100%;
            margin-top: 3rem;
        }

        footer p {
            font-size: 1rem;
        }

        footer a {
            color: #e63946;
            text-decoration: none;
            transition: color 0.3s ease;
        }

        footer a:hover {
            color: #d00000;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            header h1 {
                font-size: 2.5rem;
            }

            header p {
                font-size: 1.2rem;
            }

            .concert-info,
            .ticket-selection {
                padding: 1.5rem;
            }

            .ticket-card {
                width: 100%;
            }

            .form-container {
                padding: 2rem;
                margin: 2rem 1rem;
            }

            .band-grid {
                grid-template-columns: repeat(auto-fit, minmax(150px, 1fr));
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 2rem;
            }

            .form-container {
                padding: 1.5rem;
            }

            button[type="submit"] {
                font-size: 1.1rem;
                padding: 1rem;
            }

            .band-card img {
                height: 120px;
            }

            .band-card h3 {
                font-size: 1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>Hello Rock 2025</h1>
        <p>เทศกาลดนตรีร็อกสุดยิ่งใหญ่ 25 มกราคม 2568 ที่เขาใหญ่</p>
    </header>

    <section class="concert-info">
        <h2>เกี่ยวกับเทศกาล</h2>
        <p>ร็อคเขาใหญ่ 2025 นำเสนอประสบการณ์ดนตรีร็อกสุดมันส์กับศิลปินชั้นนำของไทยบนเวทีสุดยิ่งใหญ่ ท่ามกลางบรรยากาศธรรมชาติของเขาใหญ่ สนุกไปกับทุกวงแบบไม่มีจำกัด!</p>
        <div class="band-grid">
            <div class="band-card">
                <img src="https://img2.pic.in.th/pic/loso.jpg" alt="LOSO">
                <h3>LOSO</h3>
            </div>
            <div class="band-card">
                <img src="https://img2.pic.in.th/pic/onlymonday.jpg" alt="Only Monday">
                <h3>Only Monday</h3>
            </div>
            <div class="band-card">
                <img src="https://img2.pic.in.th/pic/25hours.jpg" alt="25 hours">
                <h3>25 hours</h3>
            </div>
            <div class="band-card">
                <img src="https://img5.pic.in.th/file/secure-sv1/musketeers.jpg" alt="Musketeers">
                <h3>Musketeers</h3>
            </div>
            <div class="band-card">
                <img src="https://img5.pic.in.th/file/secure-sv1/threemandow.jpg" alt="Three Man Down">
                <h3>Three Man Down</h3>
            </div>
            <div class="band-card">
                <img src="https://img2.pic.in.th/pic/bodyslam.jpg" alt="Bodyslam">
                <h3>Bodyslam</h3>
            </div>
            <div class="band-card">
                <img src="https://img5.pic.in.th/file/secure-sv1/bigass.jpg" alt="Big Ass">
                <h3>Big Ass</h3>
            </div>
            <div class="band-card">
                <img src="https://img2.imgbiz.com/imgbiz/potato.jpg" alt="Potato">
                <h3>Potato</h3>
            </div>
            <div class="band-card">
                <img src="https://img2.imgbiz.com/imgbiz/clash.jpg" alt="Clash">
                <h3>Clash</h3>
            </div>
            <div class="band-card">
                <img src="https://img5.pic.in.th/file/secure-sv1/klear.jpg" alt="Clear">
                <h3>Klear</h3>
            </div>
        </div>
        <p><strong>วันที่:</strong> 25 มกราคม 2568<br>
           <strong>เวลา:</strong> 16:00 - 23:00 น.<br>
           <strong>สถานที่:</strong> เขาใหญ่, นครราชสีมา<br>
           <strong>ราคาเริ่มต้น:</strong> 1,500 บาท<br>
           <strong>ราคา VIP:</strong> 3,500 บาท</p>
    </section>

    <section class="ticket-selection">
        <h2>เลือกประเภทบัตร</h2>
        <div class="ticket-options">
            <div class="ticket-card">
                <h3>บัตรธรรมดา</h3>
                <p>เข้าชมทุกวงในงาน</p>
                <p class="price">1,500 บาท</p>
                <button onclick="selectTicket('standard')">เลือกบัตรนี้</button>
            </div>
            <div class="ticket-card">
                <h3>บัตร VIP</h3>
                <p>เข้าชมทุกวง + พื้นที่พิเศษหน้าเวที</p>
                <p class="price">3,500 บาท</p>
                <button onclick="selectTicket('vip')">เลือกบัตรนี้</button>
            </div>
        </div>
    </section>

    <div class="form-container">
        <h2>กรอกข้อมูลการจอง</h2>
        <form id="ticket-form" method="POST" action="/tickets">
            @csrf
            <div class="form-group">
                <label for="name">ชื่อ-นามสกุล:</label>
                <input type="text" id="name" name="name" placeholder="กรอกชื่อ-นามสกุล" required>
            </div>

            <div class="form-group">
                <label for="email">อีเมล:</label>
                <input type="email" id="email" name="email" placeholder="กรอกอีเมล" required>
            </div>

            <div class="form-group">
                <label for="ticket-type">ประเภทบัตร:</label>
                <input type="text" id="ticket-type" name="ticket_type" readonly required>
            </div>

            <div class="form-group">
                <label for="quantity">จำนวนตั๋ว:</label>
                <input type="number" id="quantity" name="quantity" min="1" max="10" placeholder="เลือกจำนวนตั๋ว" required>
            </div>

            <div class="form-group">
                <label for="price">ราคาต่อตั๋ว:</label>
                <input type="text" id="price" name="price" readonly required>
            </div>

            <div class="form-group">
                <label for="totalPrice">ราคารวม: <span id="totalPrice" class="total-price">0 บาท</span></label>
            </div>

            <div class="form-group">
                <label for="payment">ชำระเงิน:</label>
                <img src="https://img5.pic.in.th/file/secure-sv1/S__7176196.jpg" alt="payment" class="qr-code">
                <input type="file" id="image" name="image" accept="image/*" required>
            </div>

            <button type="submit"><i class="fas fa-ticket-alt"></i> จองตั๋วทันที</button>
        </form>
        <div class="error-message" id="error-message">
            <p>เกิดข้อผิดพลาดในการจอง กรุณาลองใหม่หรือติดต่อผู้จัดงาน.</p>
        </div>
    </div>

    <footer>
        <p>Hello Rock 2025</p>
    </footer>

    <script>
        let selectedTicket = null;

        function selectTicket(type) {
            selectedTicket = type;
            const priceInput = document.getElementById("price");
            const ticketTypeInput = document.getElementById("ticket-type");
            
            if (type === 'standard') {
                priceInput.value = 1500;
                ticketTypeInput.value = "บัตรธรรมดา";
            } else {
                priceInput.value = 3500;
                ticketTypeInput.value = "บัตร VIP";
            }
            
            calculateTotalPrice();
        }

        function calculateTotalPrice() {
            const quantity = parseInt(document.getElementById("quantity").value) || 0;
            const pricePerTicket = parseFloat(document.getElementById("price").value) || 0;
            const totalPrice = quantity * pricePerTicket;
            document.getElementById("totalPrice").textContent = totalPrice.toLocaleString('th-TH') + ' บาท';
        }

        document.getElementById("quantity").addEventListener("input", calculateTotalPrice);

        // Validate form before submission
        document.getElementById("ticket-form").addEventListener("submit", function(event) {
            const ticketType = document.getElementById("ticket-type").value;
            const price = document.getElementById("price").value;
            const errorMessage = document.getElementById("error-message");

            if (!ticketType || !price) {
                event.preventDefault();
                errorMessage.style.display = "block";
                errorMessage.querySelector("p").textContent = "กรุณาเลือกประเภทบัตรก่อนจอง";
                return;
            }

            errorMessage.style.display = "none";
        });
    </script>
</body>
</html>