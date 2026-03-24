@extends('layouts.admin')

@section('title', 'Import Teachers')

@section('content')
<style>
    :root {
        --primary-green: #0F3D2E;
        --accent-amber: #F4B400;
        --bg-light: #F5F6F8;
        --text-muted: #6B7280;
    }

    .import-container {
        animation: fadeIn 0.5s ease-out;
    }

    @keyframes fadeIn {
        from { opacity: 0; transform: translateY(10px); }
        to { opacity: 1; transform: translateY(0); }
    }

    /* Stepper UI */
    .stepper {
        display: flex;
        justify-content: space-between;
        margin-bottom: 30px;
        position: relative;
    }
    .stepper::before {
        content: "";
        position: absolute;
        top: 50%; left: 0; right: 0;
        height: 2px; background: #E5E7EB;
        z-index: 1; transform: translateY(-50%);
    }
    .step {
        background: white;
        width: 35px; height: 35px;
        border-radius: 50%;
        border: 2px solid #E5E7EB;
        display: flex; align-items: center; justify-content: center;
        z-index: 2; font-weight: bold; color: var(--text-muted);
        transition: all 0.3s;
    }
    .step.active { border-color: var(--primary-green); background: var(--primary-green); color: white; }
    .step.completed { border-color: var(--accent-amber); background: var(--accent-amber); color: var(--primary-green); }

    /* Dropzone */
    .drop-zone {
        border: 2px dashed #D1D5DB;
        transition: all 0.3s ease;
        background: #FAFBFC;
        cursor: pointer;
    }
    .drop-zone:hover, .drop-zone.dragover {
        border-color: var(--primary-green);
        background: rgba(15, 61, 46, 0.05);
    }

    .preview-table th {
        background: var(--primary-green);
        color: white;
        position: sticky;
        top: 0;
    }
    
    .btn-import-primary {
        background: var(--primary-green);
        color: white;
        border: none;
        padding: 12px 24px;
        border-radius: 8px;
        font-weight: 700;
        cursor: pointer;
        transition: all 0.3s;
    }
    .btn-import-primary:disabled { background: #CCC; cursor: not-allowed; }
    .btn-import-primary:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 4px 12px rgba(15, 61, 46, 0.2); }
</style>

<div class="import-container" style="padding: 32px; max-width: 1100px; margin: 0 auto;">
    
    <div style="margin-bottom: 24px;">
        <a href="{{ route('admin.teachers.index') }}" style="text-decoration: none; color: var(--primary-green); font-weight: 600; display: flex; align-items: center; gap: 5px;">
            <span>←</span> Back to Teacher Directory
        </a>
        <h1 style="color: var(--primary-green); font-size: 28px; font-weight: 800; margin-top: 10px;">Bulk Teacher Onboarding</h1>
        <p style="color: var(--text-muted);">Effortlessly register multiple accounts via CSV upload.</p>
    </div>

    <div class="stepper">
        <div class="step active" id="step1">1</div>
        <div class="step" id="step2">2</div>
        <div class="step" id="step3">3</div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 320px; gap: 24px;">
        
        <div class="main-card" style="background: white; border-radius: 16px; box-shadow: 0 4px 20px rgba(0,0,0,0.05); padding: 32px; border: 1px solid #E5E7EB;">
            
            <form id="importForm" action="{{ route('admin.teachers.import') }}" method="POST" enctype="multipart/form-data">
                @csrf
                
                <div id="uploadSection">
                    <label style="display: block; font-weight: 700; color: var(--primary-green); margin-bottom: 15px; font-size: 16px;">Step 1: Select your CSV Data File</label>
                    <div id="dropZone" class="drop-zone" style="border-radius: 12px; padding: 40px; text-align: center;">
                        <input id="csv_file" name="csv" type="file" accept=".csv" style="display: none;">
                        <div style="font-size: 48px; margin-bottom: 10px;">📄</div>
                        <h3 id="fileNameDisplay" style="margin: 0; font-size: 18px; color: #374151;">Click to browse or drag & drop</h3>
                        <p style="color: var(--text-muted); font-size: 14px; margin-top: 8px;">Supports: .CSV (Max 4MB)</p>
                        
                        <div style="margin-top: 20px; display: flex; justify-content: center; gap: 10px;">
                            <button type="button" onclick="document.getElementById('csv_file').click()" style="background: white; border: 1.5px solid #D1D5DB; padding: 8px 20px; border-radius: 6px; font-weight: 600;">Choose File</button>
                            <a href="/sample-templates/teachers-sample.csv" style="background: #F3F4F6; color: #374151; padding: 8px 20px; border-radius: 6px; text-decoration: none; font-weight: 600; font-size: 14px;">Download Template</a>
                        </div>
                    </div>
                </div>

                <div id="previewContainer" style="display: none; margin-top: 30px; animation: fadeIn 0.4s ease;">
                    <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 12px;">
                        <h3 style="margin: 0; font-size: 16px; font-weight: 700; color: var(--primary-green);">Step 2: Data Preview</h3>
                        <span style="font-size: 12px; background: #FEF3C7; color: #92400E; padding: 4px 10px; border-radius: 12px; font-weight: 600;">Top 10 rows displayed</span>
                    </div>
                    
                    <div style="overflow-x: auto; border: 1px solid #E5E7EB; border-radius: 8px; max-height: 400px;">
                        <table id="previewTable" class="preview-table" style="width: 100%; border-collapse: collapse; font-size: 13px;">
                            </table>
                    </div>
                    
                    <div id="validationAlerts" style="margin-top: 15px;"></div>
                </div>
            </form>
        </div>

        <div style="display: flex; flex-direction: column; gap: 20px;">
            <div style="background: white; border-radius: 16px; padding: 24px; border: 1px solid #E5E7EB; box-shadow: 0 4px 12px rgba(0,0,0,0.03);">
                <h4 style="margin: 0 0 16px 0; color: var(--primary-green); font-size: 15px; font-weight: 700; border-bottom: 1px solid #F3F4F6; padding-bottom: 10px;">Action Center</h4>
                
                <button type="button" id="previewBtn" disabled class="btn-import-primary" style="width: 100%; margin-bottom: 12px; background: var(--accent-amber); color: var(--primary-green);">
                    🔍 Preview Data
                </button>
                
                <button type="submit" form="importForm" id="importBtn" disabled class="btn-import-primary" style="width: 100%;">
                    ✅ Start Import
                </button>

                <p id="statusHint" style="font-size: 12px; color: var(--text-muted); text-align: center; margin-top: 12px;">
                    Please select a valid CSV file to begin.
                </p>
            </div>

            <div style="background: #0F3D2E; border-radius: 16px; padding: 20px; color: white;">
                <h4 style="margin: 0 0 12px 0; font-size: 14px; font-weight: 700; color: var(--accent-amber);">Column Requirements</h4>
                <ul style="margin: 0; padding-left: 18px; font-size: 12px; line-height: 1.6; opacity: 0.9;">
                    <li><strong>name:</strong> Full name of teacher</li>
                    <li><strong>email:</strong> Unique work email</li>
                    <li><strong>staff_id:</strong> Unique organization ID</li>
                    <li><strong>phone_number:</strong> International format</li>
                    <li><strong>school_id:</strong> Matches system ID</li>
                </ul>
            </div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function(){
    const csvInput = document.getElementById('csv_file');
    const dropZone = document.getElementById('dropZone');
    const fileNameDisplay = document.getElementById('fileNameDisplay');
    const previewBtn = document.getElementById('previewBtn');
    const importBtn = document.getElementById('importBtn');
    const previewContainer = document.getElementById('previewContainer');
    const previewTable = document.getElementById('previewTable');
    const step1 = document.getElementById('step1');
    const step2 = document.getElementById('step2');

    // Drag and Drop Logic
    ['dragenter', 'dragover', 'dragleave', 'drop'].forEach(eventName => {
        dropZone.addEventListener(eventName, e => { e.preventDefault(); e.stopPropagation(); });
    });

    dropZone.addEventListener('dragover', () => dropZone.classList.add('dragover'));
    dropZone.addEventListener('dragleave', () => dropZone.classList.remove('dragover'));
    dropZone.addEventListener('drop', (e) => {
        dropZone.classList.remove('dragover');
        csvInput.files = e.dataTransfer.files;
        handleFileSelect();
    });

    csvInput.addEventListener('change', handleFileSelect);

    function handleFileSelect() {
        if (!csvInput.files.length) return;
        const file = csvInput.files[0];
        
        if (file.type !== "text/csv" && !file.name.endsWith('.csv')) {
            alert("Please upload a valid CSV file.");
            return;
        }

        fileNameDisplay.textContent = file.name;
        fileNameDisplay.style.color = "var(--primary-green)";
        fileNameDisplay.style.fontWeight = "800";
        
        previewBtn.disabled = false;
        previewBtn.style.background = "var(--accent-amber)";
        step1.classList.add('completed');
        document.getElementById('statusHint').textContent = "File ready. Click Preview to check data.";
    }

    previewBtn.addEventListener('click', () => {
        const reader = new FileReader();
        reader.onload = function(e) {
            const lines = e.target.result.split('\n').filter(line => line.trim() !== "");
            const rows = lines.slice(0, 11).map(line => line.split(','));

            let html = '<thead><tr>';
            rows[0].forEach(col => {
                html += `<th style="padding: 12px; text-align: left;">${col.replace(/"/g, '')}</th>`;
            });
            html += '</tr></thead><tbody>';

            rows.slice(1).forEach(row => {
                html += '<tr style="border-bottom: 1px solid #EEE;">';
                row.forEach(cell => {
                    html += `<td style="padding: 10px;">${cell.replace(/"/g, '')}</td>`;
                });
                html += '</tr>';
            });
            html += '</tbody>';

            previewTable.innerHTML = html;
            previewContainer.style.display = 'block';
            importBtn.disabled = false;
            step2.classList.add('active');
            document.getElementById('statusHint').textContent = "Verify data below then click Start Import.";
        };
        reader.readAsText(csvInput.files[0]);
    });
});
</script>
@endsection