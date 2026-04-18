<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>Complete Your Profile - KWCSC</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            padding: 40px 20px;
        }

        .setup-container {
            max-width: 600px;
            margin: 0 auto;
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
        }

        .setup-header {
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            padding: 30px;
            text-align: center;
        }

        .setup-header h1 {
            font-size: 24px;
            margin-bottom: 10px;
        }

        .setup-body {
            padding: 40px;
        }

        .staff-info {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 12px;
            margin-bottom: 30px;
            border-left: 4px solid #dc2626;
        }

        .staff-info p {
            margin: 5px 0;
            color: #333;
        }

        .staff-info strong {
            color: #dc2626;
        }

        .form-group {
            margin-bottom: 25px;
        }

        .form-group label {
            display: block;
            font-weight: 600;
            color: #333;
            margin-bottom: 10px;
        }

        .form-group label i {
            margin-right: 8px;
            color: #dc2626;
        }

        .radio-group {
            display: flex;
            gap: 20px;
            padding: 10px 0;
        }

        .radio-option {
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
        }

        .radio-option input[type="radio"] {
            width: auto;
            cursor: pointer;
        }

        input, textarea {
            width: 100%;
            padding: 12px 16px;
            border: 2px solid #e0e0e0;
            border-radius: 10px;
            font-size: 14px;
        }

        input:focus, textarea:focus {
            outline: none;
            border-color: #dc2626;
        }

        .passport-preview {
            margin-top: 15px;
            text-align: center;
        }

        .passport-preview img {
            max-width: 150px;
            border-radius: 10px;
            border: 3px solid #dc2626;
            padding: 5px;
            background: white;
        }

        .btn-submit {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #dc2626 0%, #b91c1c 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            margin-top: 10px;
        }

        .btn-submit:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(220, 38, 38, 0.4);
        }

        .hidden {
            display: none;
        }

        .alert {
            padding: 12px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .alert-error {
            background: #fee2e2;
            color: #dc2626;
            border-left: 4px solid #dc2626;
        }
    </style>
</head>
<body>
    <div class="setup-container">
        <div class="setup-header">
            <h1><i class="fas fa-user-edit"></i> Complete Your Profile</h1>
            <p>Please provide the following information to continue</p>
        </div>

        <div class="setup-body">
            @if(session('error'))
                <div class="alert alert-error">{{ session('error') }}</div>
            @endif

            <div class="staff-info">
                <p><strong>Staff Name:</strong> {{ $staff->NAME ?? $staff->name }}</p>
                <p><strong>PSN:</strong> {{ $staff->PSN ?? $staff->psn }}</p>
                <p><strong>Ministry/Department:</strong> {{ $staff->MDA ?? $staff->mda ?? 'Not specified' }}</p>
            </div>

            <form method="POST" action="/update-profile" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="staff_sn" value="{{ $staff->SN ?? $staff->sn }}">
                
                <div class="form-group">
                    <label><i class="fas fa-wheelchair"></i> Do you have any disability?</label>
                    <div class="radio-group">
                        <label class="radio-option">
                            <input type="radio" name="has_disability" value="yes"> Yes
                        </label>
                        <label class="radio-option">
                            <input type="radio" name="has_disability" value="no" checked> No
                        </label>
                    </div>
                </div>

                <div class="form-group hidden" id="disabilityGroup">
                    <label><i class="fas fa-info-circle"></i> Please describe your disability:</label>
                    <textarea name="disability_description" placeholder="e.g., Visual impairment, Mobility challenge, Hearing impairment, etc."></textarea>
                </div>

                <div class="form-group">
                    <label><i class="fas fa-camera"></i> Upload Passport Photograph</label>
                    <input type="file" name="passport" id="passport" accept="image/jpeg,image/png,image/jpg" required>
                    <div class="passport-preview" id="passportPreview"></div>
                    <small>JPEG, PNG only. Max 2MB</small>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="fas fa-check-circle"></i> Complete Profile & Continue
                </button>
            </form>
        </div>
    </div>

    <script>
        // Show/hide disability description
        const disabilityRadios = document.querySelectorAll('input[name="has_disability"]');
        const disabilityGroup = document.getElementById('disabilityGroup');
        
        disabilityRadios.forEach(radio => {
            radio.addEventListener('change', function() {
                if (this.value === 'yes') {
                    disabilityGroup.classList.remove('hidden');
                } else {
                    disabilityGroup.classList.add('hidden');
                }
            });
        });

        // Passport preview
        const passportInput = document.getElementById('passport');
        const passportPreview = document.getElementById('passportPreview');
        
        passportInput.addEventListener('change', function(e) {
            const file = e.target.files[0];
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    passportPreview.innerHTML = `<img src="${e.target.result}" alt="Preview">`;
                };
                reader.readAsDataURL(file);
            } else {
                passportPreview.innerHTML = '';
            }
        });
    </script>
</body>
</html>