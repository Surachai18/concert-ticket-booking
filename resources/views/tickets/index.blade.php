<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายการจองตั๋ว - ร็อคเขาใหญ่ 2025</title>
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
            height: 50vh;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            text-align: center;
            position: relative;
            color: #fff;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.9);
        }

        header::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0, 0, 0, 0.7);
        }

        header h1 {
            font-size: 3.8rem;
            font-weight: 700;
            z-index: 1;
            animation: zoomIn 1.2s ease-out;
        }

        header p {
            font-size: 1.5rem;
            z-index: 1;
            animation: zoomIn 1.5s ease-out 0.2s;
            opacity: 0;
            animation-fill-mode: forwards;
        }

        /* Animations */
        @keyframes zoomIn {
            from { opacity: 0; transform: scale(0.8); }
            to { opacity: 1; transform: scale(1); }
        }

        @keyframes cardFadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        /* Tickets Section */
        .tickets-container {
            max-width: 1280px;
            margin: 4rem auto;
            padding: 3rem;
            background: linear-gradient(135deg, #ffffff, #f5f5f5);
            border-radius: 25px;
            box-shadow: 0 20px 50px rgba(0, 0, 0, 0.25);
            animation: cardFadeIn 1s ease-in-out;
        }

        .tickets-container h2 {
            font-size: 3rem;
            color: #e63946;
            margin-bottom: 3rem;
            text-align: center;
            font-weight: 700;
            text-shadow: 1px 1px 4px rgba(0, 0, 0, 0.15);
        }

        /* Ticket Cards */
        .ticket-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(340px, 1fr));
            gap: 2.5rem;
            padding: 1.5rem;
        }

        .ticket-card {
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            padding: 2rem;
            transition: transform 0.4s ease, box-shadow 0.4s ease;
            position: relative;
            overflow: hidden;
            animation: cardFadeIn 0.9s ease-in-out;
            border: 2px solid transparent;
            background-clip: padding-box;
        }

        .ticket-card:hover {
            transform: translateY(-10px) scale(1.02);
            box-shadow: 0 15px 35px rgba(230, 57, 70, 0.4);
            border: 2px solid #e63946;
        }

        .ticket-card::after {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: linear-gradient(45deg, rgba(230, 57, 70, 0.1), rgba(255, 255, 255, 0));
            opacity: 0;
            transition: opacity 0.4s ease;
        }

        .ticket-card:hover::after {
            opacity: 1;
        }

        .ticket-card h3 {
            font-size: 1.8rem;
            color: #333;
            margin-bottom: 1.2rem;
            font-weight: 600;
            display: flex;
            align-items: center;
        }

        .ticket-card h3 i {
            color: #e63946;
            margin-right: 0.8rem;
            font-size: 1.6rem;
        }

        .ticket-card p {
            font-size: 1.1rem;
            color: #555;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
        }

        .ticket-card p i {
            color: #e63946;
            margin-right: 0.6rem;
            font-size: 1.3rem;
        }

        .ticket-card .badge {
            display: inline-block;
            padding: 0.4rem 0.8rem;
            background: linear-gradient(135deg, #e63946, #d00000);
            color: #fff;
            border-radius: 12px;
            font-size: 0.9rem;
            font-weight: 600;
            margin-left: 0.5rem;
        }

        .ticket-card .price {
            font-size: 1.6rem;
            font-weight: 700;
            color: #e63946;
            margin-top: 1.5rem;
            text-align: right;
            display: flex;
            align-items: center;
            justify-content: flex-end;
        }

        .ticket-card .price i {
            margin-right: 0.5rem;
        }

        /* Empty State */
        .empty-state {
            text-align: center;
            padding: 4rem;
            color: #555;
            font-size: 1.4rem;
            background: #fff;
            border-radius: 20px;
            box-shadow: 0 10px 25px rgba(0, 0, 0, 0.2);
            margin: 2.5rem 1.5rem;
            animation: cardFadeIn 1s ease-in-out;
        }

        .empty-state i {
            font-size: 5rem;
            color: #e63946;
            margin-bottom: 2rem;
            animation: pulse 2s infinite;
        }

        .empty-state p {
            margin-bottom: 2.5rem;
            font-weight: 500;
        }

        @keyframes pulse {
            0% { transform: scale(1); }
            50% { transform: scale(1.1); }
            100% { transform: scale(1); }
        }

        /* Back Button */
        .back-button {
            display: block;
            width: 240px;
            margin: 3.5rem auto;
            padding: 1.3rem;
            background: linear-gradient(135deg, #e63946, #d00000);
            color: #fff;
            text-align: center;
            text-decoration: none;
            border-radius: 15px;
            font-size: 1.4rem;
            font-weight: 600;
            transition: all 0.4s ease;
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.25);
            position: relative;
            overflow: hidden;
        }

        .back-button:hover {
            background: linear-gradient(135deg, #d00000, #e63946);
            transform: translateY(-6px);
            box-shadow: 0 12px 30px rgba(230, 57, 70, 0.6);
        }

        .back-button::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: rgba(255, 255, 255, 0.2);
            transition: left 0.4s ease;
        }

        .back-button:hover::after {
            left: 100%;
        }

        .back-button i {
            margin-right: 0.6rem;
        }

        /* Footer */
        footer {
            background: #1a1a1a;
            color: #fff;
            text-align: center;
            padding: 3rem;
            width: 100%;
            margin-top: 5rem;
        }

        footer p {
            font-size: 1.2rem;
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
                font-size: 2.8rem;
            }

            header p {
                font-size: 1.3rem;
            }

            .tickets-container {
                padding: 2rem;
                margin: 3rem 1rem;
            }

            .ticket-grid {
                grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
                gap: 2rem;
            }

            .ticket-card {
                padding: 1.5rem;
            }

            .ticket-card h3 {
                font-size: 1.6rem;
            }

            .ticket-card p {
                font-size: 1rem;
            }

            .back-button {
                width: 200px;
                font-size: 1.2rem;
            }

            .empty-state {
                padding: 3rem;
                font-size: 1.2rem;
            }
        }

        @media (max-width: 480px) {
            header h1 {
                font-size: 2.2rem;
            }

            header p {
                font-size: 1.1rem;
            }

            .ticket-grid {
                grid-template-columns: 1fr;
            }

            .ticket-card {
                padding: 1.2rem;
            }

            .empty-state i {
                font-size: 4rem;
            }

            .back-button {
                width: 180px;
                font-size: 1.1rem;
            }
        }
    </style>
</head>
<body>
    <header>
        <h1>รายการจองตั๋ว</h1>
        <p>จัดการและตรวจสอบการจองของคุณสำหรับ Hello Rock 2025</p>
    </header>

    <section class="tickets-container">
        <h2>การจองทั้งหมด</h2>
        @if ($tickets->isEmpty())
            <div class="empty-state">
                <i class="fas fa-ticket-alt"></i>
                <p>ยังไม่มีรายการจองตั๋ว เริ่มจองเลย!</p>
                <a href="/" class="back-button"><i class="fas fa-arrow-left"></i> ไปจองตั๋ว</a>
            </div>
        @else
            <div class="ticket-grid">
                @foreach ($tickets as $ticket)
                    <div class="ticket-card">
                        <h3><i class="fas fa-user"></i> {{ $ticket->name }}</h3>
                        <p><i class="fas fa-envelope"></i> {{ $ticket->email }}</p>
                        <p><i class="fas fa-ticket-alt"></i> ประเภท: {{ $ticket->ticket_type }} 
                            <span class="badge">{{ $ticket->ticket_type }}</span>
                        </p>
                        <p><i class="fas fa-users"></i> จำนวน: {{ $ticket->quantity }} ใบ</p>
                        <p><i class="fas fa-money-bill"></i> ราคาต่อตั๋ว: {{ number_format($ticket->price, 0) }} บาท</p>
                        <p class="price"><i class="fas fa-wallet"></i> รวม: {{ number_format($ticket->quantity * $ticket->price, 0) }} บาท</p>
                    </div>
                @endforeach
            </div>
            <a href="/" class="back-button"><i class="fas fa-arrow-left"></i> ไปจองตั๋ว</a>
        @endif
    </section>

    <footer>
        <p>Hello Rock 2025</p>
        
    </footer>
</body>
</html>