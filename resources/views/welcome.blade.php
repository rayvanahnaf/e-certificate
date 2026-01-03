<!DOCTYPE html>
<html>
<head>
    <title>E-Certificate Generator</title>
    <style>
        body { font-family: sans-serif; display: flex; justify-content: center; align-items: center; height: 100vh; background: #f4f7f6; }
        .form-container { background: white; padding: 30px; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); width: 400px; }
        .form-group { margin-bottom: 15px; }
        label { display: block; margin-bottom: 5px; font-weight: bold; }
        input, textarea { width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 5px; box-sizing: border-box; }
        button { width: 100%; padding: 12px; background: #2563eb; color: white; border: none; border-radius: 5px; cursor: pointer; font-size: 16px; }
        button:hover { background: #1d4ed8; }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Generate Your Certificate</h2>
        <form action="{{ route('certificate.download') }}" method="POST">
            @csrf
            <div class="form-group">
                <label>Full Name</label>
                <input type="text" name="name" placeholder="Enter your name" required>
            </div>
            <div class="form-group">
                <label>Course Name</label>
                <input type="text" name="course" placeholder="e.g., Laravel Mastery" required>
            </div>
            <div class="form-group">
                <label>Date</label>
                <input type="text" name="date" placeholder="e.g., 01 January 2026" required>
            </div>
            <div class="form-group">
                <label>Paragraph/Description</label>
                <textarea name="description" rows="3" placeholder="Type a short paragraph..."></textarea>
            </div>
            <button type="submit">Download Certificate</button>
        </form>
    </div>
</body>
</html>