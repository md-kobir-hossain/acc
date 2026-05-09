<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Upload Event Photo</title>
    
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

</head>

    <style>
        :root {
            --primary-color: #4a90e2;
            --secondary-color: #f39c12;
            --success-color: #27ae60;
            --danger-color: #e74c3c;
            --dark-color: #2c3e50;
            --light-bg: #f8f9fa;
            --border-radius: 12px;
        }

        body {
            background: linear-gradient(135deg, #bdbec1 0%, #d3d3d3 100%);
            min-height: 100vh;
            padding: 40px 0;
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        .upload-card {
            background: white;
            border-radius: var(--border-radius);
            box-shadow: 0 10px 40px rgba(0, 0, 0, 0.2);
            overflow: hidden;
            animation: slideUp 0.5s ease-out;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .card-header-custom {
            background: linear-gradient(135deg, #8d8d8d 0%, #8d8a8a 100%);
            color: white;
            padding: 25px 30px;
            border: none;
        }

        .card-header-custom h2 {
            margin: 0;
            font-size: 28px;
            font-weight: 600;
            display: flex;
            align-items: center;
            gap: 15px;
        }

        .icon-bg {
            background: rgba(255, 255, 255, 0.2);
            width: 50px;
            height: 50px;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 24px;
        }

        .card-body-custom {
            padding: 40px;
        }

        .form-label {
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 10px;
            font-size: 15px;
        }

        .form-control {
            border: 2px solid #e0e0e0;
            border-radius: 8px;
            padding: 12px 15px;
            font-size: 15px;
            transition: all 0.3s ease;
        }

        .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(74, 144, 226, 0.25);
        }

        .required-star {
            color: var(--danger-color);
        }

        .section-divider {
            margin: 35px 0;
            border: 0;
            height: 2px;
            background: linear-gradient(90deg, transparent, #e0e0e0, transparent);
        }

        .section-title {
            font-size: 20px;
            font-weight: 600;
            color: var(--dark-color);
            margin-bottom: 20px;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .section-subtitle {
            color: #6c757d;
            font-size: 14px;
            margin-bottom: 25px;
        }

        .image-card {
            background: var(--light-bg);
            border: 3px dashed #d0d0d0;
            border-radius: var(--border-radius);
            padding: 20px;
            text-align: center;
            transition: all 0.3s ease;
            position: relative;
            min-height: 350px;
        }

        .image-card:hover {
            border-color: var(--primary-color);
            background: #e8f4fd;
            transform: translateY(-3px);
            box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);
        }

        .image-card.has-image {
            border-style: solid;
            border-color: var(--success-color);
            background: #e8f8f0;
        }

        .image-preview-box {
            min-height: 220px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 15px;
            border-radius: 8px;
            overflow: hidden;
            background: white;
        }

        .preview-image {
            max-width: 100%;
            max-height: 220px;
            object-fit: contain;
            border-radius: 8px;
            display: none;
        }

        .preview-image.show {
            display: block;
            animation: fadeIn 0.3s ease;
        }

        @keyframes fadeIn {
            from { opacity: 0; }
            to { opacity: 1; }
        }

        .placeholder-content {
            color: #999;
        }

        .placeholder-content i {
            font-size: 60px;
            margin-bottom: 15px;
            color: #ccc;
        }

        .custom-file-input {
            display: none;
        }

        .file-input-label {
            display: inline-block;
            padding: 10px 20px;
            background: var(--primary-color);
            color: white;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
        }

        .file-input-label:hover {
            background: #6e8197;
            transform: translateY(-2px);
            box-shadow: 0 3px 10px rgba(74, 144, 226, 0.3);
        }

        .image-badge {
            font-size: 13px;
            padding: 5px 12px;
            border-radius: 20px;
            font-weight: 500;
            display: inline-block;
            margin-bottom: 10px;
            background: linear-gradient(135deg, #878ba1 0%, #898192 100%);
            color: white;
        }

        .remove-image-btn {
            position: absolute;
            top: 10px;
            right: 10px;
            background: var(--danger-color);
            color: white;
            border: none;
            width: 30px;
            height: 30px;
            border-radius: 50%;
            cursor: pointer;
            display: none;
            align-items: center;
            justify-content: center;
            transition: all 0.3s ease;
            z-index: 10;
        }

        .image-card.has-image .remove-image-btn {
            display: flex;
        }

        .remove-image-btn:hover {
            background: #c0392b;
            transform: scale(1.1);
        }

        .file-info {
            font-size: 12px;
            color: #6c757d;
            margin-top: 8px;
        }

        .btn-custom {
            padding: 14px 40px;
            font-size: 16px;
            font-weight: 600;
            border-radius: 8px;
            transition: all 0.3s ease;
            border: none;
        }

        .btn-submit {
            background: linear-gradient(135deg, #73799b 0%, #8a7a9a 100%);
            color: white;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(102, 126, 234, 0.4);
            color: white;
        }

        .btn-cancel {
            background: #6c757d;
            color: white;
        }

        .btn-cancel:hover {
            background: #5a6268;
            transform: translateY(-2px);
            color: white;
        }

        .button-group {
            display: flex;
            gap: 15px;
            justify-content: space-between;
            margin-top: 40px;
            padding-top: 30px;
            border-top: 2px solid #e0e0e0;
        }

        .alert-custom {
            border-radius: 8px;
            border: none;
            padding: 15px 20px;
            margin-bottom: 25px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .form-progress {
            height: 4px;
            background: #e0e0e0;
            border-radius: 2px;
            overflow: hidden;
            margin-bottom: 30px;
        }

        .form-progress-bar {
            height: 100%;
            background: linear-gradient(90deg, #a0a4b5, #a19ca7);
            width: 0%;
            transition: width 0.3s ease;
        }

        @media (max-width: 768px) {
            .card-body-custom {
                padding: 25px;
            }
            .button-group {
                flex-direction: column-reverse;
            }
            .btn-custom {
                width: 100%;
            }
        }
    </style>

    
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-10">
                <div class="upload-card">
                    <div class="card-header-custom">
                        <h2>
                            <div class="icon-bg">
                                <i class="fas fa-camera"></i>
                            </div>
                            Upload Event Photo
                        </h2>
                    </div>

                    <div class="card-body-custom">
                        <div class="form-progress">
                            <div class="form-progress-bar" id="progressBar"></div>
                        </div>

                        @if(session('success'))
                            <div class="alert alert-success alert-custom">
                                <i class="fas fa-check-circle"></i> <strong>Success!</strong> {{ session('success') }}
                            </div>
                        @endif

                        @if($errors->any())
                            <div class="alert alert-danger alert-custom">
                                <i class="fas fa-exclamation-triangle"></i> <strong>Error!</strong> Please fix the errors below.
                                <ul class="mb-0 mt-2">
                                    @foreach($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif

                        <form action="{{ route('eventPhoto.store') }}" method="POST" enctype="multipart/form-data" id="eventPhotoForm">
                            @csrf

                            <div class="row">
                                <div class="col-md-8 mb-4">
                                    <label for="title" class="form-label">
                                        Event Title <span class="required-star">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('title') is-invalid @enderror" 
                                           id="title" 
                                           name="title" 
                                           value="{{ old('title') }}"
                                           placeholder="Enter event title (e.g., Annual Sports Day 2024)"
                                           required>
                                    @error('title')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>

                                <div class="col-md-4 mb-4">
                                    <label for="date" class="form-label">
                                        Event Date <span class="required-star">*</span>
                                    </label>
                                    <input type="date" 
                                           class="form-control @error('date') is-invalid @enderror" 
                                           id="date" 
                                           name="date" 
                                           value="{{ old('date', date('Y-m-d')) }}"
                                           required>
                                    @error('date')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <hr class="section-divider">

                            <div class="section-title">
                                <i class="fas fa-images"></i> Event Images
                            </div>
                            <p class="section-subtitle">
                                <i class="fas fa-info-circle"></i> 
                                Upload up to 3 images. Supported: JPEG, PNG, JPG, GIF (Max: 2MB each)
                            </p>

                            <div class="row">
                                @for($i = 1; $i <= 3; $i++)
                                <div class="col-md-4 mb-4">
                                    <div class="image-card" id="imageCard{{ $i }}">
                                        <button type="button" class="remove-image-btn" onclick="removeImage({{ $i }})">
                                            <i class="fas fa-times"></i>
                                        </button>
                                        
                                        <div class="image-badge">Image {{ $i }}</div>
                                        
                                        <div class="image-preview-box">
                                            <img id="preview{{ $i }}" class="preview-image" src="" alt="Preview">
                                            <div id="placeholder{{ $i }}" class="placeholder-content">
                                                <i class="fas fa-cloud-upload-alt"></i>
                                                <p>Click to upload</p>
                                            </div>
                                        </div>

                                        <div class="file-input-wrapper">
                                            <input type="file" 
                                                   class="custom-file-input" 
                                                   id="image{{ $i }}" 
                                                   name="image{{ $i }}" 
                                                   accept="image/*"
                                                   onchange="previewImage({{ $i }})">
                                            <label for="image{{ $i }}" class="file-input-label">
                                                <i class="fas fa-upload"></i> Choose File
                                            </label>
                                        </div>
                                        
                                        <div class="file-info" id="fileInfo{{ $i }}">No file selected</div>
                                    </div>
                                </div>
                                @endfor
                            </div>

                            <div class="button-group">
                                <a href="{{ url()->previous() }}" class="btn btn-custom btn-cancel">
                                    <i class="fas fa-times-circle"></i> Cancel
                                </a>
                                <button type="submit" class="btn btn-custom btn-submit" id="submitBtn">
                                    <i class="fas fa-cloud-upload-alt"></i> Upload Event Photo
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

    <!-- Custom JavaScript -->
    <script>
        function previewImage(imageNumber) {
            const input = document.getElementById('image' + imageNumber);
            const preview = document.getElementById('preview' + imageNumber);
            const placeholder = document.getElementById('placeholder' + imageNumber);
            const fileInfo = document.getElementById('fileInfo' + imageNumber);
            const imageCard = document.getElementById('imageCard' + imageNumber);

            if (input.files && input.files[0]) {
                const file = input.files[0];
                
                if (file.size > 2097152) {
                    alert('File size must not exceed 2MB!');
                    input.value = '';
                    return;
                }

                const validTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
                if (!validTypes.includes(file.type)) {
                    alert('Please select a valid image (JPEG, PNG, JPG, GIF)');
                    input.value = '';
                    return;
                }

                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.classList.add('show');
                    placeholder.style.display = 'none';
                    imageCard.classList.add('has-image');
                    
                    const sizeInKB = (file.size / 1024).toFixed(2);
                    fileInfo.innerHTML = '<i class="fas fa-check-circle text-success"></i> ' + file.name + ' (' + sizeInKB + ' KB)';
                    updateProgress();
                }
                reader.readAsDataURL(file);
            }
        }

        function removeImage(imageNumber) {
            const input = document.getElementById('image' + imageNumber);
            const preview = document.getElementById('preview' + imageNumber);
            const placeholder = document.getElementById('placeholder' + imageNumber);
            const fileInfo = document.getElementById('fileInfo' + imageNumber);
            const imageCard = document.getElementById('imageCard' + imageNumber);

            input.value = '';
            preview.src = '';
            preview.classList.remove('show');
            placeholder.style.display = 'block';
            imageCard.classList.remove('has-image');
            fileInfo.textContent = 'No file selected';
            updateProgress();
        }

        function updateProgress() {
            const totalFields = 5;
            let filledFields = 0;

            if (document.getElementById('title').value) filledFields++;
            if (document.getElementById('date').value) filledFields++;
            if (document.getElementById('image1').files.length > 0) filledFields++;
            if (document.getElementById('image2').files.length > 0) filledFields++;
            if (document.getElementById('image3').files.length > 0) filledFields++;

            const progress = (filledFields / totalFields) * 100;
            document.getElementById('progressBar').style.width = progress + '%';
        }

        document.getElementById('title').addEventListener('input', updateProgress);
        document.getElementById('date').addEventListener('change', updateProgress);

        document.getElementById('eventPhotoForm').addEventListener('submit', function() {
            const submitBtn = document.getElementById('submitBtn');
            submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Uploading...';
            submitBtn.disabled = true;
        });
    </script>
</body>
</html>