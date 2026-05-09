<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Event</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <style>

body {
        background: linear-gradient(135deg, #050520 0%, #0a0a1a 25%, #08081a 50%, #050515 75%, #000000 100%);
        min-height: 100vh;
        font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        position: relative;
        overflow-x: hidden;
    }

    body::before {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(circle at 20% 80%, rgba(120, 119, 198, 0.15) 0%, transparent 50%),
            radial-gradient(circle at 80% 20%, rgba(255, 255, 255, 0.05) 0%, transparent 50%),
            radial-gradient(circle at 40% 40%, rgba(120, 119, 198, 0.1) 0%, transparent 50%);
        pointer-events: none;
        z-index: -1;
    }

    body::after {
        content: '';
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: 
            radial-gradient(2px 2px at 20px 30px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 40px 70px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 90px 40px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 130px 80px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 160px 120px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 200px 50px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 240px 90px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 280px 130px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 320px 70px, white, rgba(0,0,0,0)),
            radial-gradient(2px 2px at 360px 110px, white, rgba(0,0,0,0));
        background-size: 400px 200px;
        animation: twinkle 5s infinite;
        pointer-events: none;
        z-index: -1;
    }

    @keyframes twinkle {
        0%, 100% { opacity: 0.7; }
        50% { opacity: 1; }
    }

    /* Add this to make some stars twinkle at different rates */
    body::after {
        animation: twinkle 5s infinite;
    }

    /* Add a shooting star animation */
    .shooting-star {
        position: fixed;
        top: 0;
        left: 0;
        width: 4px;
        height: 4px;
        background: white;
        border-radius: 50%;
        box-shadow: 0 0 0 4px rgba(255, 255, 255, 0.1),
                    0 0 0 8px rgba(255, 255, 255, 0.1),
                    0 0 20px rgba(255, 255, 255, 1);
        animation: shooting 15s linear infinite;
        pointer-events: none;
        z-index: -1;
        opacity: 0;
    }

    .shooting-star::before {
        content: '';
        position: absolute;
        top: 50%;
        transform: translateY(-50%);
        width: 300px;
        height: 1px;
        background: linear-gradient(90deg, rgba(255,255,255,1), transparent);
    }

    @keyframes shooting {
        0% {
            transform: translate(0, 0) rotate(20deg);
            opacity: 1;
        }
        70% {
            opacity: 1;
        }
        100% {
            transform: translate(1000px, 300px) rotate(20deg);
            opacity: 0;
        }
    }

    /* Add multiple shooting stars with different delays */
    .shooting-star:nth-child(1) {
        top: 10%;
        left: -100px;
        animation-delay: 3s;
    }

    .shooting-star:nth-child(2) {
        top: 25%;
        left: -100px;
        animation-delay: 8s;
        animation-duration: 12s;
    }

    .shooting-star:nth-child(3) {
        top: 40%;
        left: -100px;
        animation-delay: 15s;
        animation-duration: 10s;
    }


        .container {
            padding: 40px 20px;
        }

        .event {
            opacity: 0;
            transform: translateY(60px);
            transition: all 0.6s cubic-bezier(0.4, 0, 0.2, 1);
            border: none;
            border-radius: 20px;
            overflow: hidden;
            background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(10px);
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3), 0 0 20px rgba(120, 119, 198, 0.2);
            margin-bottom: 30px;
            position: relative;
        }

        .event.visible {
            opacity: 1;
            transform: translateY(0);
        }

        .event.hidden {
            opacity: 0;
            transform: translateY(60px);
        }

        .event:hover {
            transform: translateY(-15px) scale(1.02);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.4), 0 0 30px rgba(120, 119, 198, 0.3);
        }

        .event::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #7b68ee, #4169e1, #00bfff);
        }

        .event img {
            height: 250px;
            width: 100%;
            object-fit: cover;
            transition: transform 0.3s ease;
        }

        .event:hover img {
            transform: scale(1.05);
        }

        .event-body {
            background: linear-gradient(145deg, #ffffff, #f8f9ff);
            padding: 25px;
            border-radius: 0 0 20px 20px;
            position: relative;
        }

        .event-title {
            font-size: 1.4rem;
            font-weight: 700;
            color: #2c3e50;
            margin-bottom: 10px;
            line-height: 1.3;
        }

        .event-date {
            font-size: 0.95rem;
            color: #7f8c8d;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .event-text {
            font-size: 0.95rem;
            color: #555;
            line-height: 1.6;
            margin-bottom: 20px;
        }

        .event-text.truncated {
            display: -webkit-box;
            -webkit-line-clamp: 3;
            -webkit-box-orient: vertical;
            overflow: hidden;
        }

        .btn-primary {
            background: linear-gradient(45deg, #4169e1, #7b68ee);
            border: none;
            border-radius: 25px;
            padding: 12px 25px;
            font-weight: 600;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .btn-primary:hover {
            background: linear-gradient(45deg, #7b68ee, #4169e1);
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(65, 105, 225, 0.4);
        }

        .btn-primary::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-primary:hover::before {
            left: 100%;
        }

        #scrollspyHeading2 {
            text-align: center;
            margin: 40px 0;
            color: #ffffff;
            font-weight: 700;
            font-size: 2.5rem;
            text-shadow: 2px 2px 8px rgba(0, 0, 0, 0.7), 0 0 20px rgba(120, 119, 198, 0.5);
            letter-spacing: 1px;
        }

        .event-item {
            display: grid;
            grid-template-columns: repeat(3, 1fr);
            gap: 30px;
            max-width: 1400px;
            margin: 0 auto;
        }

        /* Modal Styles */
        .modal-content {
            border-radius: 20px;
            border: none;
            overflow: hidden;
        }

        .modal-header {
            background: linear-gradient(45deg, #667eea, #764ba2);
            color: white;
            border: none;
            padding: 20px 30px;
        }

        .modal-title {
            font-weight: 700;
            font-size: 1.5rem;
        }

        .btn-close {
            filter: invert(1);
        }

        .modal-body {
            padding: 30px;
            background: linear-gradient(145deg, #ffffff, #f8f9ff);
        }

        .modal-body img {
            border-radius: 15px;
            margin-bottom: 20px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
        }

        .modal-date {
            color: #667eea;
            font-weight: 600;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .modal-description {
            line-height: 1.8;
            color: #444;
            font-size: 1.05rem;
        }

        /* Animation for cards appearing */
        @keyframes fadeInUp {
            from {
                opacity: 0;
                transform: translateY(60px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        /* Responsive adjustments */
        @media (max-width: 992px) {
            .event-item {
                grid-template-columns: repeat(2, 1fr);
                gap: 20px;
            }
        }

        @media (max-width: 768px) {
            .event-item {
                grid-template-columns: 1fr;
                gap: 20px;
            }
            
            .event {
                width: 100% !important;
                max-width: none;
            }
            
            #scrollspyHeading2 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <h2 id="scrollspyHeading2">
            <i class="fas fa-calendar-alt me-3"></i>
            All Events Here
        </h2>
        
        <div class="event-item" id="eventsContainer">
            @foreach($data as $item)
            <div class="card event" data-aos-delay="100">
                <img src="{{ asset('images/'. $item->image) }}" class="card-img-top" alt="Tech Conference">
                <div class="card-body event-body">
                    <h5 class="card-title event-title">{{$item->title}}</h5>
                    <p class="card-title event-date">
                        <i class="fas fa-calendar"></i>
                            {{ $item->date }}
                    </p>
                    <p class="card-text event-text truncated">
                      
                        {{ $item->description }}
                      
                    </p>
                    <button class="btn btn-primary show-more-btn" 
                            data-title="{{ $item->title }}"
                            data-date="{{ $item->date }}"
                            data-image="{{ asset('images/'. $item->image) }}"
                            data-description="{{ $item->description }}">
                        <i class="fas fa-eye me-2"></i>See Details
                    </button>
                </div>
            </div>
            @endforeach
        </div>
    </div>

    <!-- Modal -->
    <div class="modal fade" id="eventModal" tabindex="-1" aria-labelledby="eventModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="eventModalLabel">Event Details</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body">
                    <img id="modalImage" src="" alt="" class="img-fluid w-100" style="height: 300px; object-fit: cover;">
                    <div class="modal-date mt-3" id="modalDate">
                        <i class="fas fa-calendar"></i>
                        <span></span>
                    </div>
                    <div class="modal-description" id="modalDescription"></div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap/5.3.0/js/bootstrap.bundle.min.js"></script>
    <script>
        // Intersection Observer for scroll animations
        const observerOptions = {
            threshold: 0.1,
            rootMargin: '0px 0px -50px 0px'
        };

        const observer = new IntersectionObserver((entries) => {
            entries.forEach(entry => {
                if (entry.isIntersecting) {
                    entry.target.classList.add('visible');
                    entry.target.classList.remove('hidden');
                } else {
                    entry.target.classList.remove('visible');
                    entry.target.classList.add('hidden');
                }
            });
        }, observerOptions);

        // Observe all event cards
        document.querySelectorAll('.event').forEach(card => {
            observer.observe(card);
        });

        // Modal functionality
        const modal = new bootstrap.Modal(document.getElementById('eventModal'));
        const modalTitle = document.getElementById('eventModalLabel');
        const modalImage = document.getElementById('modalImage');
        const modalDate = document.querySelector('#modalDate span');
        const modalDescription = document.getElementById('modalDescription');

        // Show More button functionality
        document.querySelectorAll('.show-more-btn').forEach(button => {
            button.addEventListener('click', function() {
                const title = this.getAttribute('data-title');
                const date = this.getAttribute('data-date');
                const image = this.getAttribute('data-image');
                const description = this.getAttribute('data-description');

                modalTitle.textContent = title;
                modalImage.src = image;
                modalImage.alt = title;
                modalDate.textContent = date;
                modalDescription.textContent = description;

                modal.show();
            });
        });

        // Add some entrance animation delay
        setTimeout(() => {
            document.querySelectorAll('.event').forEach((card, index) => {
                setTimeout(() => {
                    card.style.animation = `fadeInUp 0.6s ease forwards`;
                }, index * 200);
            });
        }, 100);
    </script>
</body>
</html>