@extends('layouts.app3')

@section('content')

<head>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">

    <style>
        :root {
            --primary: #F26A00;
            --primary-soft: #ff8c3a;
            --bg: #fafcff;
            --surface: #ffffff;
            --text: #0f172a;
            --text-light: #475569;
            --border: #e2e8f0;
            --radius: 16px;
            --shadow: 0 6px 24px rgba(15,23,42,0.08);
        }

        body {
            font-family: 'Poppins', system-ui, sans-serif;
            background: var(--bg);
            color: var(--text);
            line-height: 1.6;
            font-size: 15px;
        }

        .upload-container {
            max-width: 760px;
            margin: 0 auto;
            padding: 2.5rem 1rem 5rem;
        }

        .page-title {
            font-size: 2.2rem;
            font-weight: 700;
            text-align: center;
            margin-bottom: 0.5rem;
            color: var(--text);
        }

        .greeting-balance {
            text-align: center;
            font-size: 1.15rem;
            color: var(--text-light);
            margin-bottom: 2.5rem;
        }

        .greeting-balance strong {
            color: var(--text);
            font-weight: 600;
        }

        .upload-card {
            background: var(--surface);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 2.5rem 2rem;
            margin-bottom: 2.5rem;
        }

        .card-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
            text-align: center;
            margin-bottom: 2rem;
        }

        .dropzone {
            border: 2px dashed var(--primary);
            border-radius: 12px;
            padding: 3.5rem 1.5rem;
            text-align: center;
            background: rgba(242,106,0,0.03);
            transition: all 0.3s ease;
            cursor: pointer;
        }

        .dropzone:hover,
        .dropzone.dragover {
            border-color: var(--primary-soft);
            background: rgba(242,106,0,0.08);
            box-shadow: 0 0 0 6px rgba(242,106,0,0.12);
        }

        .dropzone-icon {
            font-size: 4rem;
            color: var(--primary);
            margin-bottom: 1rem;
        }

        .dropzone-text {
            font-size: 1.2rem;
            margin-bottom: 0.5rem;
            font-weight: 500;
        }

        .dropzone-hint {
            font-size: 0.95rem;
            color: var(--text-light);
        }

        .file-name-preview {
            margin-top: 1.5rem;
            font-size: 1rem;
            color: var(--text);
            font-weight: 500;
        }

        .upload-submit {
            width: 100%;
            max-width: 360px;
            margin: 2.5rem auto 0;
            padding: 1.1rem;
            background: var(--primary);
            color: white;
            border: none;
            border-radius: 12px;
            font-size: 1.1rem;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        .upload-submit:hover:not(:disabled) {
            background: var(--primary-soft);
            transform: translateY(-2px);
        }

        .upload-submit:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .history-card,
        .guidelines-card {
            background: var(--surface);
            border-radius: var(--radius);
            border: 1px solid var(--border);
            box-shadow: var(--shadow);
            padding: 2.5rem 2rem;
            margin-bottom: 2.5rem;
        }

        .section-title {
            font-size: 1.5rem;
            font-weight: 600;
            color: var(--primary);
            text-align: center;
            margin-bottom: 1.8rem;
        }

        .table th {
            background: rgba(242,106,0,0.07);
            color: var(--text);
            font-weight: 600;
            text-align: center;
        }

        .table td {
            text-align: center;
            vertical-align: middle;
        }

        .badge {
            padding: 0.6rem 1.2rem;
            border-radius: 2rem;
            font-size: 0.95rem;
            font-weight: 500;
        }

        .badge-success { background: #d1fae5; color: #065f46; }
        .badge-warning { background: #fef3c7; color: #92400e; }
        .badge-danger  { background: #fee2e2; color: #991b1b; }

        .guidelines-list {
            list-style: none;
            padding: 0;
        }

        .guidelines-list li {
            display: flex;
            align-items: flex-start;
            gap: 12px;
            margin-bottom: 1.2rem;
            font-size: 1rem;
            color: var(--text-light);
        }

        .guidelines-list li i {
            color: var(--primary);
            font-size: 1.4rem;
            margin-top: 4px;
        }

        .empty-history {
            text-align: center;
            color: var(--text-light);
            padding: 4rem 1rem;
            font-size: 1.1rem;
        }

        @media (max-width: 576px) {
            .upload-container { padding: 2rem 1rem 4rem; }
            .upload-card, .history-card, .guidelines-card { padding: 1.8rem 1.4rem; }
        }
    </style>
</head>

<div class="upload-container">

    <h1 class="page-title">Upload Receipt</h1>

    <div class="greeting">
        Hello <strong>{{ auth()->user()->name }}</strong> • 
        Current Balance: <strong>₦{{ number_format(App\Models\Deposit::where('user_id', auth()->id())->where('status', 'approved')->sum('amount'), 2) }}</strong>
    </div>

    <!-- Upload Card -->
    <div class="upload-card">
        <h2 class="card-title">Submit Payment Proof</h2>

        @if(session('success') || session('error') || $errors->any())
            <script>
                document.addEventListener("DOMContentLoaded", () => {
                    @if(session('success'))
                        Swal.fire({ icon: 'success', title: 'Success', text: "{{ session('success') }}", timer: 3000, showConfirmButton: false });
                    @endif
                    @if(session('error'))
                        Swal.fire({ icon: 'error', title: 'Error', text: "{{ session('error') }}", timer: 3000, showConfirmButton: false });
                    @endif
                });
            </script>
        @endif

        @if($errors->any())
            <div class="alert alert-danger text-center mb-4">
                <ul class="mb-0" style="text-align:left; padding-left:1.5rem;">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <!-- 
            IMPORTANT: Replace with correct route + deposit ID
            Examples:
            - If this is for a specific deposit: {{ route('deposit.uploadReceipt', $deposit->id) }}
            - If latest pending: {{ route('deposit.uploadReceipt', $latestPending->id ?? '') }}
        -->
        <form action="{{ route('deposit.uploadReceipt', $deposit->id ?? '') }}" method="POST" enctype="multipart/form-data">
            @csrf

            <div class="form-group">
                <div class="dropzone" id="dropzoneArea">
                    <input type="file" name="receipt" id="receiptFile" class="d-none" accept="image/*,.pdf" required>
                    <label for="receiptFile" class="d-block">
                        <div class="dropzone-icon">
                            <i class="fas fa-cloud-upload-alt"></i>
                        </div>
                        <div class="dropzone-text">Click or drag your receipt here</div>
                        <div class="dropzone-hint">JPG, PNG, PDF • Max 5MB</div>
                        <div id="fileNamePreview" class="file-name-preview"></div>
                    </label>
                </div>
            </div>

            <button type="submit" class="upload-submit" id="uploadSubmitBtn">Upload Receipt</button>
        </form>
    </div>

    <!-- History -->
    <div class="history-card">
        <h2 class="section-title">Deposit History</h2>

        @if($deposits->isEmpty())
            <div class="empty-history">
                <i class="far fa-folder-open fa-3x mb-3 d-block" style="color:#cbd5e1;"></i>
                No deposits found yet.
            </div>
        @else
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Amount</th>
                            <th>Status</th>
                            <th>Receipt</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($deposits as $deposit)
                            <tr>
                                <td>₦{{ number_format($deposit->amount, 2) }}</td>
                                <td>
                                    <span class="badge badge-{{ $deposit->status }}">
                                        {{ ucfirst($deposit->status) }}
                                    </span>
                                </td>
                                <td>
                                    @if($deposit->receipt)
                                        <a href="{{ asset('storage/' . $deposit->receipt) }}" target="_blank" class="text-decoration-none">
                                            <i class="fas fa-file-pdf me-1"></i> View
                                        </a>
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $deposit->created_at->format('d M Y') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endif
    </div>

    <!-- Guidelines -->
    <div class="guidelines-card">
        <h2 class="guidelines-title">Upload Guidelines</h2>
        <ul class="guidelines-list">
            <li><i class="fas fa-check-circle"></i> Upload clear proof of payment (screenshot or PDF)</li>
            <li><i class="fas fa-check-circle"></i> File must show amount, date, and transaction reference</li>
            <li><i class="fas fa-check-circle"></i> Supported formats: JPG, PNG, PDF (max 5MB)</li>
            <li><i class="fas fa-check-circle"></i> Verification usually takes 1–3 hours after upload</li>
            <li><i class="fas fa-check-circle"></i> Contact support if upload fails or takes too long</li>
        </ul>
    </div>

</div>

<script>
// Drag & drop + file preview
const dropzone = document.getElementById('dropzoneArea');
const fileInput = document.getElementById('receiptFile');
const preview = document.getElementById('fileNamePreview');

['dragenter', 'dragover', 'dragleave', 'drop'].forEach(evt => {
    dropzone.addEventListener(evt, e => e.preventDefault());
});

dropzone.addEventListener('dragenter', () => dropzone.classList.add('dragover'));
dropzone.addEventListener('dragleave', () => dropzone.classList.remove('dragover'));
dropzone.addEventListener('drop', e => {
    dropzone.classList.remove('dragover');
    const files = e.dataTransfer.files;
    if (files.length) {
        fileInput.files = files;
        showFileName(files[0].name);
    }
});

fileInput.addEventListener('change', () => {
    if (fileInput.files.length) {
        showFileName(fileInput.files[0].name);
    }
});

function showFileName(name) {
    preview.textContent = `Selected file: ${name}`;
}
</script>

@endsection