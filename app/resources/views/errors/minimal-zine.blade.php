<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $heading }} · Frozen Rites</title>
    <style>
        body{margin:0;min-height:100vh;display:flex;align-items:center;justify-content:center;background:#3c3b39;font-family:'Courier New',monospace;color:#2b2b29;padding:16px;box-sizing:border-box}
        .sheet{max-width:620px;width:100%;background:#cfcdc8;background-image:repeating-linear-gradient(0deg,rgba(0,0,0,.04) 0 1px,transparent 1px 3px);box-shadow:inset 0 0 70px rgba(0,0,0,.45),0 0 0 1px #000;padding:36px 28px}
        .bar{background:#0a0a0a;color:#e6e4df;padding:10px 16px;letter-spacing:.32em;margin-bottom:28px}
        .stamp{display:inline-block;transform:rotate(-4deg);border:3px double #3a3a38;color:#3a3a38;padding:4px 18px;text-align:center;font-family:Georgia,serif;font-size:56px;line-height:1}
        h1{font-family:Georgia,serif;font-weight:400;color:#141413;font-size:34px;margin:22px 0 10px}
        p{line-height:1.6;margin:0 0 18px}
        a{display:inline-block;background:#141413;color:#e6e4df;padding:12px 20px;text-decoration:none;letter-spacing:.2em;font-size:14px}
    </style>
</head>
<body>
    <div class="sheet">
        <div class="bar">FROZEN RITES</div>
        <span class="stamp">{{ $code }}</span>
        <h1>{{ $heading }}</h1>
        <p>{{ $text }}</p>
        <a href="/">VOLVER AL INICIO</a>
    </div>
</body>
</html>
