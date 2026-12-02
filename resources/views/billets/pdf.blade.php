<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Billet EventPredict</title>

    <style>
        @page {
            size: A5 portrait;
            margin: 0;
        }

        * {
            box-sizing: border-box;
        }

        html, body {
            margin: 0;
            padding: 0;
            background: #eef0fb;
            font-family: DejaVu Sans, sans-serif;
            color: #1e293b;
            font-size: 10px;
        }

        .page {
            padding: 22px 24px;
        }

        /* ============ CARTE DU BILLET ============ */
        .ticket {
            background: #ffffff;
            border: 1px solid #c7d2fe;
            border-radius: 16px;
            overflow: hidden;
            page-break-inside: avoid;
        }

        /* Bandeau tricolore (simule un dégradé) */
        .stripe td {
            height: 6px;
            padding: 0;
            font-size: 1px;
            line-height: 1px;
        }

        /* ============ EN-TÊTE ============ */
        .header {
            background: #0f1b4d;
            padding: 18px 22px 16px;
        }

        .header-table {
            width: 100%;
            border-collapse: collapse;
        }

        .brand {
            font-size: 24px;
            font-weight: bold;
            letter-spacing: 3px;
            color: #ffffff;
        }

        .brand span {
            color: #a78bfa;
        }

        .subtitle {
            margin-top: 5px;
            font-size: 8px;
            letter-spacing: 2px;
            color: #93c5fd;
        }

        .badge {
            display: inline-block;
            padding: 6px 12px;
            border: 1px solid #a78bfa;
            border-radius: 20px;
            background: #1e2a78;
            color: #ddd6fe;
            font-size: 8px;
            font-weight: bold;
            letter-spacing: 1.5px;
            text-align: center;
        }

        /* ============ CONTENU ============ */
        .content {
            padding: 18px 22px 6px;
        }

        .section-label {
            font-size: 8px;
            font-weight: bold;
            color: #7c3aed;
            text-transform: uppercase;
            letter-spacing: 2px;
        }

        .event-title {
            margin-top: 6px;
            font-size: 21px;
            font-weight: bold;
            line-height: 1.2;
            color: #0f1b4d;
        }

        .title-bar {
            width: 42px;
            height: 3px;
            margin: 10px 0 12px;
            background: #7c3aed;
            border-radius: 3px;
        }

        /* Catégorie */
        .category-pill {
            display: inline-block;
            padding: 6px 14px;
            background: #7c3aed;
            border-radius: 20px;
            color: #ffffff;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 0.8px;
            text-transform: uppercase;
        }

        .category-caption {
            margin-bottom: 5px;
            font-size: 7.5px;
            font-weight: bold;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        /* Dates */
        .dates {
            width: 100%;
            margin-top: 14px;
            border-collapse: separate;
            border-spacing: 0;
        }

        .date-cell {
            width: 46%;
            padding: 10px 12px;
            background: #f5f3ff;
            border: 1px solid #ddd6fe;
            border-radius: 10px;
            vertical-align: top;
        }

        .date-arrow {
            width: 8%;
            text-align: center;
            font-size: 15px;
            font-weight: bold;
            color: #7c3aed;
            vertical-align: middle;
        }

        .info-label {
            font-size: 7.5px;
            font-weight: bold;
            color: #7c3aed;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .date-day {
            margin-top: 5px;
            font-size: 14px;
            font-weight: bold;
            color: #0f1b4d;
        }

        .date-hour {
            margin-top: 2px;
            font-size: 10px;
            font-weight: bold;
            color: #2563eb;
        }

        /* Lieu */
        .location {
            margin-top: 10px;
            padding: 10px 12px;
            background: #eff6ff;
            border: 1px solid #bfdbfe;
            border-left: 4px solid #2563eb;
            border-radius: 8px;
        }

        .location .info-label {
            color: #2563eb;
        }

        .location-value {
            margin-top: 4px;
            font-size: 11px;
            font-weight: bold;
            color: #0f1b4d;
            line-height: 1.35;
        }

        /* ============ PERFORATION ============ */
        .perforation {
            position: relative;
            margin-top: 16px;
            height: 18px;
        }

        .perforation .line {
            position: absolute;
            top: 8px;
            left: 14px;
            right: 14px;
            border-top: 2px dashed #c4b5fd;
        }

        .notch-left,
        .notch-right {
            position: absolute;
            top: 0;
            width: 18px;
            height: 18px;
            border-radius: 9px;
            background: #eef0fb;
            border: 1px solid #c7d2fe;
        }

        .notch-left  { left: -10px; }
        .notch-right { right: -10px; }

        /* ============ PARTIE BASSE ============ */
        .stub {
            padding: 10px 22px 16px;
        }

        .stub-table {
            width: 100%;
            border-collapse: collapse;
        }

        .stub-left {
            vertical-align: middle;
            padding-right: 12px;
        }

        .stub-right {
            width: 150px;
            vertical-align: middle;
            text-align: center;
        }

        .reference {
            padding: 9px 11px;
            background: #0f1b4d;
            border-radius: 9px;
        }

        .reference-label {
            font-size: 7px;
            font-weight: bold;
            color: #93c5fd;
            text-transform: uppercase;
            letter-spacing: 1.2px;
        }

        .reference-value {
            margin-top: 5px;
            font-family: DejaVu Sans Mono, monospace;
            font-size: 12px;
            font-weight: bold;
            color: #ffffff;
            letter-spacing: 1px;
            word-wrap: break-word;
        }

        .qr-title {
            margin-top: 12px;
            font-size: 11px;
            font-weight: bold;
            color: #0f1b4d;
            line-height: 1.3;
        }

        .qr-description {
            margin-top: 4px;
            font-size: 8px;
            color: #64748b;
            line-height: 1.45;
        }

        .qr-frame {
            display: inline-block;
            padding: 7px;
            background: #ffffff;
            border: 2px solid #7c3aed;
            border-radius: 12px;
        }

        .qr-frame img {
            width: 122px;
            height: 122px;
        }

        .qr-instruction {
            margin-top: 6px;
            font-size: 7px;
            font-weight: bold;
            color: #7c3aed;
            letter-spacing: 1.2px;
        }

        /* Avertissement */
        .notice {
            margin: 0 22px 16px;
            padding: 8px 12px;
            background: #fffbeb;
            border: 1px solid #fde68a;
            border-left: 4px solid #f59e0b;
            border-radius: 7px;
            color: #92400e;
            font-size: 8px;
            line-height: 1.5;
        }

        /* ============ PIED DE PAGE ============ */
        .footer {
            padding: 10px 16px;
            background: #0f1b4d;
            text-align: center;
            color: #93c5fd;
            font-size: 7.5px;
            line-height: 1.6;
        }

        .footer-brand {
            color: #ffffff;
            font-weight: bold;
            letter-spacing: 1px;
        }
    </style>
</head>

<body>
<div class="page">

    <div class="ticket">

        {{-- Bandeau tricolore --}}
        <table class="stripe" width="100%" cellspacing="0" cellpadding="0">
            <tr>
                <td style="background:#7c3aed; width:40%;">&nbsp;</td>
                <td style="background:#2563eb; width:35%;">&nbsp;</td>
                <td style="background:#06b6d4; width:25%;">&nbsp;</td>
            </tr>
        </table>

        {{-- En-tête --}}
        <div class="header">
            <table class="header-table">
                <tr>
                    <td>
                        <div class="brand">EVENT<span>PREDICT</span></div>
                        <div class="subtitle">VOTRE PASS ÉLECTRONIQUE</div>
                    </td>
                    <td style="text-align:right; vertical-align:middle;">
                        <div class="badge">E-TICKET</div>
                    </td>
                </tr>
            </table>
        </div>

        <div class="content">

            {{-- Événement --}}
            <div class="section-label">Votre événement</div>
            <div class="event-title">{{ $evenement->titre }}</div>
            <div class="title-bar"></div>

            {{-- Catégorie --}}
            <div class="category-caption">Catégorie du billet</div>
            <div class="category-pill">
                {{ $categorie->libelle_categorie ?? $categorie->nom_categorie ?? 'Billet standard' }}
            </div>

            {{-- Dates --}}
            <table class="dates">
                <tr>
                    <td class="date-cell">
                        <div class="info-label">Début</div>
                        <div class="date-day">{{ $evenement->date_debut->format('d/m/Y') }}</div>
                        <div class="date-hour">à {{ $evenement->date_debut->format('H:i') }}</div>
                    </td>

                    <td class="date-arrow">&rarr;</td>

                    <td class="date-cell">
                        <div class="info-label">Fin</div>
                        <div class="date-day">{{ $evenement->date_fin->format('d/m/Y') }}</div>
                        <div class="date-hour">à {{ $evenement->date_fin->format('H:i') }}</div>
                    </td>
                </tr>
            </table>

            {{-- Lieu --}}
            <div class="location">
                <div class="info-label">Lieu de l'événement</div>
                <div class="location-value">{{ $evenement->lieu ?? 'Non renseigné' }}</div>
            </div>

        </div>

        {{-- Perforation --}}
        <div class="perforation">
            <div class="notch-left"></div>
            <div class="line"></div>
            <div class="notch-right"></div>
        </div>

        {{-- Souche : référence + QR code --}}
        <div class="stub">
            <table class="stub-table">
                <tr>
                    <td class="stub-left">
                        <div class="reference">
                            <div class="reference-label">N° de référence du billet</div>
                            <div class="reference-value">{{ $billet->code_unique }}</div>
                        </div>

                        <div class="qr-title">Présentez votre QR Code à l'entrée</div>
                        <div class="qr-description">
                            Ce code permet à l'agent de vérifier
                            la validité de votre billet.
                        </div>
                    </td>

                    <td class="stub-right">
                        <div class="qr-frame">
                            <img src="data:image/png;base64,{{ $qrCodeBase64 }}" alt="QR Code du billet">
                        </div>
                        <div class="qr-instruction">SCANNEZ • VÉRIFIEZ • ACCÉDEZ</div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- Avertissement --}}
        <div class="notice">
            <strong>Important :</strong>
            ce billet est utilisable une seule fois et uniquement
            pendant la période de validité de l'événement.
            Toute réutilisation sera refusée.
        </div>

        {{-- Pied de page --}}
        <div class="footer">
            Billet électronique généré par <span class="footer-brand">EVENTPREDICT</span><br>
            Conservez ce document et présentez-le à l'entrée de l'événement.
        </div>

    </div>

</div>
</body>
</html>
