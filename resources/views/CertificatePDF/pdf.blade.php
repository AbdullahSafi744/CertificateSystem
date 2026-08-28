<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <style>
        @page { size: A4 landscape; margin: 0; }
        
        body { font-family: 'Georgia', serif; text-align: center; margin: 0; padding: 0; }
        
        .certificate-container {
            width: 157mm;  
            height: 130mm; 
            border: 10px double #ad4444;
            padding: 80px 40px;
            box-sizing: border-box; 
            page-break-after: always; 
            position: relative;
            margin-left:200px;
        }
        
        .logo { max-width: 120px; margin-bottom: 20px; }
        .title { font-size: 30px; font-weight: bold; color: #2c3e50; text-transform: uppercase; }
        .org { font-size: 18px; color: #7f8c8d; margin-top: 5px; }
        .name { font-size: 40px; color: #ff0000; margin: 30px 0; border-bottom: 2px solid #0055de; display: inline-block; padding-bottom: 5px; }
        .desc { font-size: 16px; color: #34495e; max-width: 70%; margin: 0 auto 30px auto; line-height: 1.8; }
        .date { font-weight: bold; color: #7f8c8d; margin-top: 40px; }
        

        .barcode-box {
            position: absolute;
            bottom: 20px;  
            right: 10px;   
            font-family: monospace;
            font-size: 14px;
            color: black;
            border: 1px solid #ccc;
            padding: 8px 15px;
            border-radius: 5px;
            background-color: #f9f9f9;
        }
    </style>
</head>
<body>

    @foreach ($students as $student)
    <div class="certificate-container">
        
        @if ($template && $template->logo_path)
            <img src="{{ public_path('storage/' . $template->logo_path) }}" class="logo"><br>
        @endif
        
        @if ($template)
            <div class="title">{{ $template->certificate_title }}</div>
            <div class="org">Proudly presented by {{ $template->organization_name }}</div>
        @endif
        
        <div class="name">
            @if ($student->gender == 'male') Mr. @elseif ($student->gender == 'female') Madam @endif {{ $student->name }}
        </div>
        
        @if ($template)
            <div class="desc">{{ $template->description }}</div>
            <div class="date">Date: {{ date('F d, Y', strtotime($template->certificate_date)) }}</div>
        @endif

        <div class="barcode-box">
            BarCode : {{ $student->barcode }}
        </div>

    </div>
    @endforeach

</body>
</html>