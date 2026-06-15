<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificat - {{ $course->title }}</title>
    <style>
        @page {
            margin: 0;
            size: A4 landscape;
        }
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            width: 297mm;
            height: 210mm;
            background: #ffffff;
            overflow: hidden;
        }

        /* ── Fond principal avec dégradé simulé par blocs ── */
        .bg-left {
            position: absolute;
            top: 0; left: 0;
            width: 72mm;
            height: 210mm;
            background-color: #1a1a2e;
        }
        .bg-right {
            position: absolute;
            top: 0; left: 72mm;
            width: 225mm;
            height: 210mm;
            background-color: #f8f9fc;
        }

        /* ── Barre d'accent verticale ── */
        .accent-bar {
            position: absolute;
            top: 0; left: 72mm;
            width: 4mm;
            height: 210mm;
            background-color: #6c3fc5;
        }

        /* ── Cercles décoratifs fond gauche ── */
        .deco-circle-1 {
            position: absolute;
            top: -30mm; left: -25mm;
            width: 90mm; height: 90mm;
            border-radius: 50%;
            background-color: #6c3fc5;
            opacity: 0.18;
        }
        .deco-circle-2 {
            position: absolute;
            bottom: -20mm; left: -20mm;
            width: 70mm; height: 70mm;
            border-radius: 50%;
            background-color: #9b59b6;
            opacity: 0.22;
        }
        .deco-circle-3 {
            position: absolute;
            top: 70mm; left: 10mm;
            width: 40mm; height: 40mm;
            border-radius: 50%;
            background-color: #8e44ad;
            opacity: 0.15;
        }

        /* ── Colonne gauche (panel sombre) ── */
        .left-panel {
            position: absolute;
            top: 0; left: 0;
            width: 72mm;
            height: 210mm;
            text-align: center;
            color: #ffffff;
        }
        .left-logo-wrap {
            margin-top: 18mm;
            margin-bottom: 6mm;
        }
        .logo-icon {
            font-size: 22pt;
            line-height: 1;
        }
        .logo-text {
            font-size: 16pt;
            font-weight: bold;
            letter-spacing: 2px;
            color: #ffffff;
        }
        .logo-sub {
            font-size: 7pt;
            letter-spacing: 4px;
            color: #a78bfa;
            text-transform: uppercase;
            margin-top: 2mm;
        }

        /* Séparateur gauche */
        .left-sep {
            width: 30mm;
            margin: 5mm auto;
            border: none;
            border-top: 1px solid rgba(255,255,255,0.25);
        }

        .left-label {
            font-size: 6.5pt;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #a78bfa;
            margin-bottom: 3mm;
        }
        .left-value {
            font-size: 8pt;
            color: #e2d9f3;
            line-height: 1.6;
            padding: 0 6mm;
        }

        /* Badge score */
        .score-badge {
            display: inline-block;
            margin: 4mm auto;
            padding: 2mm 6mm;
            border: 1px solid #a78bfa;
            border-radius: 20px;
            font-size: 9pt;
            color: #a78bfa;
        }

        /* QR / ID vérif */
        .verif-box {
            position: absolute;
            bottom: 10mm;
            left: 0; right: 0;
            text-align: center;
            padding: 0 5mm;
        }
        .verif-label {
            font-size: 5.5pt;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #7c6ea0;
            margin-bottom: 1.5mm;
        }
        .verif-uuid {
            font-size: 5pt;
            color: #9b8ab8;
            word-break: break-all;
            line-height: 1.5;
        }

        /* ── Colonne droite (contenu) ── */
        .right-panel {
            position: absolute;
            top: 0;
            left: 78mm;  /* 72 + 4 (accent) + 2 marge */
            width: 211mm;
            height: 210mm;
            padding: 0;
        }

        /* Bandeau supérieur droit */
        .top-band {
            height: 2mm;
            background-color: #6c3fc5;
            width: 100%;
        }

        .content-wrap {
            padding: 12mm 14mm 0 14mm;
        }

        /* "CERTIFICAT DE" en petites caps */
        .cert-label {
            font-size: 8pt;
            letter-spacing: 5px;
            text-transform: uppercase;
            color: #6c3fc5;
            font-weight: bold;
        }
        /* Titre principal */
        .cert-title {
            font-size: 28pt;
            font-weight: bold;
            color: #1a1a2e;
            letter-spacing: 1px;
            line-height: 1.1;
            margin-top: 1mm;
        }
        .cert-title-accent {
            color: #6c3fc5;
        }

        /* Ligne dorée de séparation */
        .title-sep {
            margin: 4mm 0;
            width: 40mm;
            height: 1mm;
            background-color: #f0c040;
        }

        /* "Ceci certifie que" */
        .certifies-that {
            font-size: 9.5pt;
            color: #666;
            margin-bottom: 1mm;
        }

        /* Nom de l'étudiant */
        .student-name {
            font-size: 22pt;
            font-weight: bold;
            color: #1a1a2e;
            border-bottom: 2px solid #6c3fc5;
            display: inline-block;
            padding-bottom: 1mm;
            margin-bottom: 3mm;
            letter-spacing: 0.5px;
        }

        /* Corps du texte */
        .body-text {
            font-size: 9.5pt;
            color: #555;
            line-height: 1.7;
            margin-bottom: 1mm;
        }
        .course-name {
            font-size: 12pt;
            font-weight: bold;
            color: #1a1a2e;
        }
        .teacher-name {
            color: #6c3fc5;
            font-weight: bold;
        }

        /* Zone compétences */
        .skills-label {
            font-size: 6.5pt;
            letter-spacing: 3px;
            text-transform: uppercase;
            color: #999;
            margin: 3mm 0 2mm 0;
        }
        .skill-pill {
            display: inline-block;
            background-color: #ede9fe;
            color: #6c3fc5;
            font-size: 7pt;
            padding: 1mm 4mm;
            border-radius: 20px;
            margin-right: 2mm;
            margin-bottom: 1.5mm;
        }

        /* ── Footer bas droite ── */
        .footer-right {
            position: absolute;
            bottom: 10mm;
            left: 78mm;
            width: 211mm;
            padding: 0 14mm;
        }
        .footer-line {
            width: 100%;
            height: 0.3mm;
            background-color: #ddd;
            margin-bottom: 4mm;
        }
        .footer-table {
            width: 100%;
            border-collapse: collapse;
        }
        .footer-table td {
            vertical-align: top;
            padding: 0;
        }
        .footer-col-label {
            font-size: 6pt;
            letter-spacing: 2px;
            text-transform: uppercase;
            color: #999;
            margin-bottom: 1mm;
        }
        .footer-col-value {
            font-size: 8.5pt;
            font-weight: bold;
            color: #1a1a2e;
        }
        .footer-col-sub {
            font-size: 7pt;
            color: #888;
        }
        .sig-line {
            width: 35mm;
            border-top: 1.5px solid #1a1a2e;
            margin-bottom: 1.5mm;
        }

        /* Étoiles décoratives */
        .stars {
            color: #f0c040;
            font-size: 10pt;
            letter-spacing: 2px;
        }

        /* Coin bas droit décoratif */
        .deco-corner {
            position: absolute;
            bottom: 0; right: 0;
            width: 22mm; height: 22mm;
            background-color: #6c3fc5;
            opacity: 0.12;
        }
        .deco-corner-2 {
            position: absolute;
            bottom: 5mm; right: 5mm;
            width: 10mm; height: 10mm;
            background-color: #f0c040;
            opacity: 0.25;
        }
    </style>
</head>
<body>

    <!-- Fonds -->
    <div class="bg-left"></div>
    <div class="bg-right"></div>
    <div class="accent-bar"></div>

    <!-- Déco cercles -->
    <div class="deco-circle-1"></div>
    <div class="deco-circle-2"></div>
    <div class="deco-circle-3"></div>

    <!-- Coins décoratifs bas droit -->
    <div class="deco-corner"></div>
    <div class="deco-corner-2"></div>

    <!-- ══ PANNEAU GAUCHE ══ -->
    <div class="left-panel">
        <div class="left-logo-wrap">
            <div class="logo-icon">&#127891;</div>
            <div class="logo-text">EduTech</div>
            <div class="logo-sub">Plateforme e-learning</div>
        </div>

        <hr class="left-sep">

        <div class="left-label">Date de délivrance</div>
        <div class="left-value">{{ $issue_date }}</div>

        <hr class="left-sep">

        <div class="left-label">Score obtenu</div>
        @if($certificate->score_obtained)
        <div class="score-badge">{{ number_format($certificate->score_obtained, 1) }}%</div>
        <div class="left-value" style="margin-top:2mm;">
            <div class="stars">
                @php $stars = round($certificate->score_obtained / 20); @endphp
                @for($i = 0; $i < 5; $i++)
                    {{ $i < $stars ? '★' : '☆' }}
                @endfor
            </div>
        </div>
        @else
        <div class="score-badge">100%</div>
        @endif

        <hr class="left-sep">

        <div class="left-label">Formateur</div>
        <div class="left-value">{{ $teacher->name }}</div>

        <div class="verif-box">
            <div class="verif-label">ID de vérification</div>
            <div class="verif-uuid">{{ $certificate->uuid }}</div>
        </div>
    </div>

    <!-- ══ PANNEAU DROIT ══ -->
    <div class="right-panel">
        <div class="top-band"></div>
        <div class="content-wrap">

            <div class="cert-label">Certificat de</div>
            <div class="cert-title">
                Comp<span class="cert-title-accent">létion</span>
            </div>

            <div class="title-sep"></div>

            <div class="certifies-that">Ce certificat atteste que</div>

            <div class="student-name">{{ $student->name }}</div>

            <div class="body-text">
                a complété avec succès le cours
            </div>
            <div class="course-name">&laquo;&nbsp;{{ $course->title }}&nbsp;&raquo;</div>
            <div class="body-text" style="margin-top:1mm;">
                dispensé par <span class="teacher-name">{{ $teacher->name }}</span>
                sur la plateforme <strong>EduTech</strong>.
            </div>

            <div class="skills-label">Compétences validées</div>
            <span class="skill-pill">&#10003;&nbsp; Cours 100% complété</span>
            <span class="skill-pill">&#10003;&nbsp; Quiz réussi</span>
            <span class="skill-pill">&#10003;&nbsp; Certification officielle</span>

        </div>
    </div>

    <!-- ══ FOOTER BAS DROITE ══ -->
    <div class="footer-right">
        <div class="footer-line"></div>
        <table class="footer-table">
            <tr>
                <td style="width:40%;">
                    <div class="footer-col-label">Délivré le</div>
                    <div class="footer-col-value">{{ $issue_date }}</div>
                    <div class="footer-col-sub">EduTech &mdash; Plateforme officielle</div>
                </td>
                <td style="width:30%; text-align:center;">
                    <div class="sig-line" style="margin: 0 auto 1.5mm auto;"></div>
                    <div class="footer-col-value" style="font-size:8pt;">{{ $teacher->name }}</div>
                    <div class="footer-col-sub">Enseignant certifié</div>
                </td>
                <td style="width:30%; text-align:right;">
                    <div class="footer-col-label">Vérification</div>
                    <div class="footer-col-sub" style="font-size:6.5pt;">edutech.com/verify</div>
                    <div class="footer-col-sub" style="font-size:5.5pt; margin-top:1mm;">{{ substr($certificate->uuid, 0, 18) }}...</div>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
