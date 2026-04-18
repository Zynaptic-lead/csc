<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Dashboard - {{ $staff->NAME ?? $staff->name }}</title>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #f5f5f5;
            padding: 20px;
        }

        /* Print Styles */
        @media print {
            body {
                background: white;
                padding: 0;
            }
            .no-print {
                display: none !important;
            }
            .document-card {
                box-shadow: none;
                padding: 0;
            }
            .passport-img {
                border: 1px solid #ddd;
            }
        }

        .document-card {
            max-width: 800px;
            margin: 0 auto;
            background: white;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            overflow: hidden;
        }

        /* Header */
        .header {
            background: #0b1e3c;
            color: white;
            padding: 30px;
            text-align: center;
        }

        .header h1 {
            font-size: 22px;
            margin-bottom: 5px;
        }

        .header h2 {
            font-size: 16px;
            font-weight: normal;
            opacity: 0.9;
        }

        .header p {
            font-size: 12px;
            margin-top: 10px;
            opacity: 0.7;
        }

        /* Content */
        .content {
            padding: 30px;
        }

        /* Passport Section */
        .passport-section {
            text-align: center;
            margin-bottom: 30px;
            padding-bottom: 20px;
            border-bottom: 2px solid #eee;
        }

        .passport-img {
            width: 150px;
            height: 150px;
            border-radius: 10px;
            border: 3px solid #dc2626;
            padding: 5px;
            background: white;
            object-fit: cover;
        }

        .passport-label {
            margin-top: 10px;
            color: #666;
            font-size: 12px;
        }

        /* Info Grid */
        .info-grid {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 20px;
            margin-bottom: 30px;
        }

        .info-row {
            padding: 12px 0;
            border-bottom: 1px dashed #ddd;
        }

        .info-label {
            font-size: 12px;
            color: #666;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 5px;
        }

        .info-label i {
            margin-right: 5px;
            color: #dc2626;
        }

        .info-value {
            font-size: 16px;
            font-weight: 600;
            color: #333;
        }

        /* Full width row */
        .full-width {
            grid-column: span 2;
        }

        /* Disability Badge */
        .disability-badge {
            display: inline-block;
            padding: 4px 12px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
        }

        .disability-yes {
            background: #fee2e2;
            color: #dc2626;
        }

        .disability-no {
            background: #e8f5e9;
            color: #10b981;
        }

        .disability-desc {
            margin-top: 8px;
            font-size: 13px;
            color: #666;
            font-style: italic;
        }

        /* Actions */
        .actions {
            margin-top: 30px;
            padding-top: 20px;
            border-top: 2px solid #eee;
            text-align: center;
        }

        .btn {
            padding: 10px 24px;
            border: none;
            border-radius: 8px;
            font-size: 14px;
            font-weight: 600;
            cursor: pointer;
            margin: 0 5px;
            display: inline-flex;
            align-items: center;
            gap: 8px;
        }

        .btn-print {
            background: #0b1e3c;
            color: white;
        }

        .btn-print:hover {
            background: #1a2a4f;
        }

        .btn-logout {
            background: #dc2626;
            color: white;
        }

        .btn-logout:hover {
            background: #b91c1c;
        }

        @media (max-width: 600px) {
            .info-grid {
                grid-template-columns: 1fr;
            }
            .full-width {
                grid-column: span 1;
            }
            .content {
                padding: 20px;
            }
        }
    </style>
</head>
<body>

<div class="document-card">
    <div class="header">
        <h1>KWARA STATE CIVIL SERVICE COMMISSION</h1>
        <h2>2025 CBT PROMOTIONAL EXAMINATION</h2>
        <p>Official Staff Identification Slip</p>
        <p>Generated on: {{ now()->format('d M Y, h:i A') }}</p>
    </div>

    <div class="content">
        <!-- Passport Section -->
        <div class="passport-section">
            @php
                $passportPath = $staff->passport ?? null;
                $passportUrl = $passportPath && file_exists(public_path($passportPath)) 
                    ? asset($passportPath) 
                    : 'https://ui-avatars.com/api/?background=dc2626&color=fff&size=150&name=' . urlencode($staff->NAME ?? 'Staff');
            @endphp
            <img src="{{ $passportUrl }}" alt="Passport" class="passport-img" id="passportImg">
            <div class="passport-label">
                <i class="fas fa-camera"></i> Passport Photograph
            </div>
        </div>

        <!-- Staff Information Grid -->
        <div class="info-grid">
            <div class="info-row">
                <div class="info-label"><i class="fas fa-user"></i> Full Name</div>
                <div class="info-value">{{ $staff->NAME ?? $staff->name }}</div>
            </div>

            <div class="info-row">
                <div class="info-label"><i class="fas fa-id-card"></i> PSN</div>
                <div class="info-value">{{ $staff->PSN ?? $staff->psn }}</div>
            </div>

            <div class="info-row">
                <div class="info-label"><i class="fas fa-building"></i> Ministry/Department</div>
                <div class="info-value">{{ $staff->MDA ?? $staff->mda }}</div>
            </div>

            <div class="info-row">
                <div class="info-label"><i class="fas fa-chart-line"></i> Proposed Rank</div>
                <div class="info-value">{{ $staff->PROPOSED_RANK ?? $staff->proposed_rank }}</div>
            </div>

            <div class="info-row">
                <div class="info-label"><i class="fas fa-star"></i> Grade Level</div>
                <div class="info-value">GL {{ $staff->GL ?? $staff->gl }}</div>
            </div>

            <div class="info-row">
                <div class="info-label"><i class="fas fa-phone-alt"></i> Phone Number</div>
                <div class="info-value">{{ $staff->GSM_NO ?? $staff->gsm_no }}</div>
            </div>

            <!-- Disability Status -->
            <div class="info-row full-width">
                <div class="info-label"><i class="fas fa-wheelchair"></i> Disability Status</div>
                <div class="info-value">
                    @php
                        $hasDisability = $staff->has_disability ?? false;
                    @endphp
                    @if($hasDisability)
                        <span class="disability-badge disability-yes">
                            <i class="fas fa-wheelchair"></i> Yes
                        </span>
                        @if($staff->disability_description)
                            <div class="disability-desc">
                                <i class="fas fa-info-circle"></i> {{ $staff->disability_description }}
                            </div>
                        @endif
                    @else
                        <span class="disability-badge disability-no">
                            <i class="fas fa-check-circle"></i> No
                        </span>
                    @endif
                </div>
            </div>

            <!-- Profile Status -->
            <div class="info-row full-width">
                <div class="info-label"><i class="fas fa-check-circle"></i> Profile Status</div>
                <div class="info-value">
                    @if($staff->is_profile_complete)
                        <span class="disability-badge disability-no">✓ Complete</span>
                    @else
                        <span class="disability-badge disability-yes">⚠ Incomplete</span>
                    @endif
                </div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="actions no-print">
            <button class="btn btn-print" onclick="window.print()">
                <i class="fas fa-print"></i> Print as Evidence
            </button>
            <a href="/logout">
                <button class="btn btn-logout">
                    <i class="fas fa-sign-out-alt"></i> Logout
                </button>
            </a>
        </div>
    </div>
</div>

<script>
    // Ensure passport image loads with fallback
    const passportImg = document.getElementById('passportImg');
    if (passportImg) {
        passportImg.onerror = function() {
            this.src = 'https://ui-avatars.com/api/?background=dc2626&color=fff&size=150&name={{ urlencode($staff->NAME ?? "Staff") }}';
        };
    }
</script>

</body>
</html>