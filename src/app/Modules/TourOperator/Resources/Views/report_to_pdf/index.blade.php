<!DOCTYPE html PUBLIC "-//W3C//DTD XHTML 1.0 Strict//EN" "http://www.w3.org/TR/xhtml1/DTD/xhtml1-strict.dtd">
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Categorization application</title>
    <style type="text/css">
        @font-face {
            font-family: 'e-Ukraine';
            src: url('{{ resource_path('fonts/e-Ukraine-Regular.eot') }}');
            src: local('e-Ukraine Regular'),
            url('{{ resource_path('fonts/e-Ukraine-Regular.woff2') }}') format('woff2'),
            url('{{ resource_path('fonts/e-Ukraine-Regular.woff') }}') format('woff'),
            url('{{ resource_path('fonts/e-Ukraine-Regular.ttf') }}') format('truetype');
        }

        * {
            font-family: 'e-Ukraine';
            fill: red;
        }

        @page {
            margin: 0;
        }

        body {
            background-color: #E7EEF3;
            padding: 5%;
        }

        p {
            margin: 0 !important;
            padding: 0 !important;
            font-size: 16px;
        }


        img {
            display: block;
            max-width: 600px;
            /*max-height:95px;*/
            width: auto;
            height: auto;
        }

        .page-break {
            page-break-after: always;
        }

        .flex-box_item {
            border: solid 1px gray;
            padding: 8px;
        }

        .flex-box_item:not(:first-child) {
            margin-left: 20px;
        }

        header > h1 {
            font-size: 32px;
            text-align: center;
            line-height: 40px;
            letter-spacing: -0.02em;
            color: #000;
            margin: 0 !important;
        }

        h1 {
            font-size: 30px;
            line-height: 40px;
            letter-spacing: -0.02em;
            color: #000;
            margin: 0 !important;
        }

        h2 {
            font-size: 24px;
            line-height: 32px;
            color: #000;
            letter-spacing: -0.02em;
            margin: 0 !important;
        }
    </style>
</head>
<body>
<header>
    <h1>Статистичний звіт</h1>
    <h1>від {{ $dateOfSignedReport->translatedFormat('d F Y') }} року</h1>
</header>

<main>
    @include('tour_operator::report_to_pdf.sections.group')
</main>

{{--<div class="page-break"></div>--}}

{{--<footer>--}}

{{--</footer>--}}
</body>
</html>
