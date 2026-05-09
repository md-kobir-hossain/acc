<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Group Photo Gallery</title>
    <link rel="icon" type="image/png" href="{{ asset('images/acc-club.jpg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        :root {
            --primary-color: #4361ee;
            --secondary-color: #3f37c9;
            --accent-color: #4cc9f0;
            --danger-color: #f72585;
            --success-color: #4ad66d;
            --light-bg: #f8f9fa;
            --dark-text: #212529;
            --light-text: #f8f9fa;
        }
        
        body {
            background: var(--light-bg);
            font-family: 'Poppins', sans-serif;
            color: var(--dark-text);
            overflow-x: hidden;
        }
        
        .hero-section {
            background: linear-gradient(135deg, var(--primary-color) 0%, var(--secondary-color) 100%);
            color: var(--light-text);
            padding: 5rem 0;
            text-align: center;
            margin-bottom: 3rem;
            position: relative;
            overflow: hidden;
        }
        
        .hero-section::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            bottom: 0;
            background: url('data:image/svg+xml;utf8,<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 100 100" preserveAspectRatio="none"><path d="M0,0 L100,0 L100,100 L0,100 Z" fill="none" stroke="rgba(255,255,255,0.1)" stroke-width="2"/></svg>');
            background-size: 50px 50px;
            opacity: 0.3;
        }
        
        .hero-section h1 {
            font-size: 3.5rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
            text-shadow: 2px 2px 8px rgba(0,0,0,0.2);
            position: relative;
            animation: fadeInDown 1s ease;
        }
        
        .hero-section p {
            font-size: 1.25rem;
            opacity: 0.9;
            max-width: 600px;
            margin: 0 auto;
            position: relative;
            animation: fadeIn 1.5s ease;
        }
        
        .hero-section i {
            font-size: 2rem;
            margin-bottom: 1rem;
            display: inline-block;
            animation: pulse 2s infinite;
        }
        
        .gallery-container {
            display: grid;
            grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
            gap: 2.5rem;
            padding: 0 2rem 4rem;
            max-width: 1400px;
            margin: 0 auto;
        }
        
        .photo-frame {
            background: white;
            border-radius: 16px;
            overflow: hidden;
            box-shadow: 0 15px 30px rgba(0,0,0,0.1);
            transition: all 0.4s cubic-bezier(0.175, 0.885, 0.32, 1.275);
            display: flex;
            flex-direction: column;
            position: relative;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.6s forwards;
        }
        
        .photo-frame:nth-child(1) { animation-delay: 0.1s; }
        .photo-frame:nth-child(2) { animation-delay: 0.2s; }
        .photo-frame:nth-child(3) { animation-delay: 0.3s; }
        .photo-frame:nth-child(4) { animation-delay: 0.4s; }
        .photo-frame:nth-child(5) { animation-delay: 0.5s; }
        .photo-frame:nth-child(6) { animation-delay: 0.6s; }
        
        .photo-frame:hover {
            transform: translateY(-10px) scale(1.03);
            box-shadow: 0 20px 40px rgba(0,0,0,0.15);
        }
        
        .photo-frame img {
            width: 100%;
            height: 280px;
            object-fit: cover;
            transition: transform 0.5s ease;
        }
        
        .photo-frame:hover img {
            transform: scale(1.05);
        }
        
        
        .button-group {
            display: flex;
            justify-content: space-around;
            padding: 1rem;
            background-color: white;
            border-top: 1px solid rgba(0,0,0,0.05);
        }
        
        .btn-custom {
            border: none;
            border-radius: 8px;
            padding: 0.6rem 1.5rem;
            font-weight: 600;
            transition: all 0.3s ease;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            display: flex;
            align-items: center;
            gap: 8px;
        }
        
        .btn-custom:hover {
            transform: translateY(-3px);
            box-shadow: 0 8px 20px rgba(0,0,0,0.15);
        }
        
        .btn-custom:active {
            transform: translateY(1px);
        }
        
        .btn-add-photo {
            background-color: var(--success-color);
            color: white;
            padding: 0.8rem 2rem;
            font-size: 1.1rem;
            border-radius: 12px;
            letter-spacing: 0.5px;
        }
        
        .btn-add-photo:hover {
            background-color: #3ac45d;
        }
        
        .btn-edit {
            background-color: var(--primary-color);
            color: white;
        }
        
        .btn-edit:hover {
            background-color: #3a56e8;
        }
        
        .btn-delete {
            background-color: var(--danger-color);
            color: white;
        }
        
        .btn-delete:hover {
            background-color: #e5177b;
        }
        
        .add-photo-section {
            text-align: center;
            margin-bottom: 4rem;
            padding: 2.5rem;
            background: white;
            border-radius: 16px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.08);
            max-width: 600px;
            margin-left: auto;
            margin-right: auto;
            transform: translateY(20px);
            opacity: 0;
            animation: fadeInUp 0.6s 0.3s forwards;
            border: 1px solid rgba(0,0,0,0.05);
        }
        
        .add-photo-section h2 {
            margin-bottom: 1.5rem;
            color: var(--dark-text);
            font-weight: 700;
            position: relative;
            display: inline-block;
        }
        
        .add-photo-section h2::after {
            content: '';
            position: absolute;
            bottom: -8px;
            left: 50%;
            transform: translateX(-50%);
            width: 60px;
            height: 3px;
            background: var(--accent-color);
            border-radius: 3px;
        }
        
        .add-photo-section .form-control {
            border-radius: 10px;
            padding: 0.8rem 1.2rem;
            border: 1px solid rgba(0,0,0,0.1);
            transition: all 0.3s ease;
        }
        
        .add-photo-section .form-control:focus {
            border-color: var(--accent-color);
            box-shadow: 0 0 0 0.25rem rgba(76, 201, 240, 0.25);
        }
        
        .floating-icons {
            position: fixed;
            bottom: 30px;
            right: 30px;
            display: flex;
            flex-direction: column;
            gap: 15px;
            z-index: 100;
        }
        
        .floating-btn {
            width: 60px;
            height: 60px;
            border-radius: 50%;
            background: var(--primary-color);
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 10px 25px rgba(67, 97, 238, 0.3);
            transition: all 0.3s ease;
            cursor: pointer;
            border: none;
        }
        
        .floating-btn:hover {
            transform: translateY(-5px) scale(1.1);
            background: var(--secondary-color);
        }
        
        .floating-btn i {
            font-size: 1.5rem;
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 0;
            max-width: 600px;
            margin: 0 auto;
            opacity: 0;
            animation: fadeIn 1s 0.5s forwards;
        }
        
        .empty-state i {
            font-size: 5rem;
            color: var(--accent-color);
            margin-bottom: 1.5rem;
            opacity: 0.7;
        }
        
        .empty-state h3 {
            font-size: 1.8rem;
            margin-bottom: 1rem;
            color: var(--dark-text);
        }
        
        .empty-state p {
            font-size: 1.1rem;
            color: #6c757d;
            margin-bottom: 2rem;
        }
        
        @keyframes float {
            0% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
            100% { transform: translateY(0px); }
        }
        
        @media (max-width: 768px) {
            .hero-section h1 {
                font-size: 2.5rem;
            }
            
            .gallery-container {
                grid-template-columns: 1fr;
                padding: 0 1rem 3rem;
            }
            
            .add-photo-section {
                padding: 2rem 1.5rem;
                margin: 0 1rem 3rem;
            }
        }
        
        /* Watermark effect on photos */
        .photo-frame::before {
            content: 'Wonderful Gallery';
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 2rem;
            font-weight: 700;
            color: rgba(255,255,255,0.1);
            pointer-events: none;
            z-index: 1;
            opacity: 0;
            transition: opacity 0.5s ease;
        }
        
        .photo-frame:hover::before {
            opacity: 1;
        }
    </style>
</head>
<body>

    <div class="hero-section">
        <i class="fas fa-camera-retro"></i>
        <h1>Group Photo Gallery</h1>
        <p>Upload the Best Group Photo Of Your Club</p>
    </div>

    @if(count($groupPhoto) > 0)
    <div class="gallery-container">
    @foreach($groupPhoto as $item)
    <div class="photo-frame">
        <img src="{{ asset($item->image) }}" alt="Gallery Photo {{ $item->id }}">
        <div class="message  alert-primary text-center fw-semibold rounded shadow-sm mt-3">
            📸 Wonderful Memory
        </div>
        <div class="button-group">
            <form action="{{ url('updateData', $item->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                <input type="file" name="image" id="newImage_{{ $item->id }}" class="form-control mb-2" required>
                <div id="sizeError_{{ $item->id }}" class="alert alert-danger d-none mt-2">
                    ❌ Image size must be 2MB or less.
                </div>
                <button type="submit" class="btn btn-custom btn-edit">Update</button>
            </form>
            <form action="{{ url('deletData/'.$item->id) }}" method="GET">
                <button type="submit" class="btn btn-custom btn-delete">Delete</button>
            </form>
        </div>
    </div>
    @endforeach

    </div>
    @else
    <div class="empty-state">
        <i class="fas fa-images"></i>
        <h3>Your Gallery is Empty</h3>
        <p>Start by uploading your first photo to create wonderful memories</p>
        <a href="#upload" class="btn btn-custom btn-add-photo">
            <i class="fas fa-plus"></i> Add First Photo
        </a>
    </div>
    @endif

    <div class="floating-icons">
        <button class="floating-btn" onclick="window.scrollTo({top: 0, behavior: 'smooth'})">
            <i class="fas fa-arrow-up"></i>
        </button>
        <button class="floating-btn" onclick="document.getElementById('newImage').click()">
            <i class="fas fa-camera"></i>
        </button>
    </div>

    <div class="add-photo-section animate__animated">
    <h2>Share The Best Group Moment</h2>
    <form action="editGroupPhoto" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="mb-3">
            <label for="newImageMain" class="form-label visually-hidden">Upload Image</label>
            <input type="file" name="image" id="newImageMain" class="form-control" required accept="image/*">
            <div id="sizeErrorMain" class="alert alert-danger d-none mt-2">
                ❌ Image size must be 2MB or less.
            </div>
        </div>
        <button type="submit" class="btn btn-custom btn-add-photo">
            <i class="fas fa-cloud-upload-alt"></i> Upload Photo
        </button>
    </form>
</div>


    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        // Add animation to elements when they come into view
        const animateOnScroll = () => {
            const elements = document.querySelectorAll('.photo-frame, .add-photo-section');
            
            elements.forEach(element => {
                const elementPosition = element.getBoundingClientRect().top;
                const screenPosition = window.innerHeight / 1.2;
                
                if(elementPosition < screenPosition) {
                    element.style.animation = 'fadeInUp 0.6s forwards';
                }
            });
        };
        
        window.addEventListener('scroll', animateOnScroll);
        document.addEventListener('DOMContentLoaded', animateOnScroll);
        
        // Add hover effect to gallery items
        document.querySelectorAll('.photo-frame').forEach(frame => {
            frame.addEventListener('mouseenter', () => {
                frame.style.transform = 'translateY(-10px) scale(1.03)';
                frame.style.boxShadow = '0 20px 40px rgba(0,0,0,0.15)';
            });
            
            frame.addEventListener('mouseleave', () => {
                frame.style.transform = 'translateY(0) scale(1)';
                frame.style.boxShadow = '0 15px 30px rgba(0,0,0,0.1)';
            });
        });
        
        // Preview image before upload
        document.getElementById('newImage').addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(event) {
                    // You could show a preview here if you want
                    console.log('Image selected:', file.name);
                };
                reader.readAsDataURL(file);
            }
        });
    </script>

    <!-- ----------------------- js validation------------------------- -->

    <script>
    function attachSizeValidator(imageInputId, errorDivId) {
        const imageInput = document.getElementById(imageInputId);
        const errorDiv = document.getElementById(errorDivId);

        if (!imageInput || !errorDiv) return;

        imageInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (!file) return;

            // Reset previous error message
            errorDiv.classList.add('d-none');
            errorDiv.innerText = '';

            // Check file size
            if (file.size > 2 * 1024 * 1024) {
                errorDiv.innerText = '❌ Image size must be 2MB or less.';
                errorDiv.classList.remove('d-none');
                e.target.value = '';
                return;
            }

            // Check image aspect ratio (2:1)
            const img = new Image();
            const reader = new FileReader();

            reader.onload = function(event) {
                img.src = event.target.result;
            };

            img.onload = function() {
                const width = img.width;
                const height = img.height;
                const ratio = width / height;

                if (Math.abs(ratio - 2) > 0.1) { // Allow a little margin
                    errorDiv.innerText = '❌ Please select an image with a 2:1 aspect ratio.';
                    errorDiv.classList.remove('d-none');
                    imageInput.value = '';
                } else {
                    errorDiv.classList.add('d-none');
                }
            };

            reader.readAsDataURL(file);
        });
    }

    document.addEventListener('DOMContentLoaded', function() {
        // For main upload section
        attachSizeValidator('newImageMain', 'sizeErrorMain');

        // For each image in photo frame
        @foreach($groupPhoto as $item)
            attachSizeValidator('newImage_{{ $item->id }}', 'sizeError_{{ $item->id }}');
        @endforeach
    });
</script>



</body>
</html>

