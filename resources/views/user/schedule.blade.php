@php
\Carbon\Carbon::setLocale('it');
@endphp
<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Orario Utente</title>
    <link href="https://fonts.googleapis.com/css2?family=KG+Simply+the+Best+by+Kimberly+Geswein&display=swap" rel="stylesheet" />
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
            font-family: 'KG Simply the Best by Kimberly Geswein', cursive;
        }
        table {
            width: 100vw;
            height: 100vh;
            border-collapse: collapse;
            table-layout: fixed;
        }
        thead tr:first-child {
            background-color: #d0ebff;
        }
        th, td {
            border: 1px solid #ccc;
            padding: 5px;
            vertical-align: top;
            overflow: hidden;
            font-size: 18px;
            text-align: center;
            background-color: transparent;
            user-select: none;
        }
        th:first-child, td:first-child {
            background-color: #d0ebff;
            width: 10%;
        }

        textarea {
            width: 100%;
            height: 100%;
            box-sizing: border-box;
            border: none;
            resize: none;
            font-size: 14px;
            font-family: 'Arial', sans-serif;
            background-color: transparent;
            pointer-events: auto;
            text-align: center;
            padding: 0;
            line-height: 1.05; /* leggermente più spazio */
            display: block;
            overflow: auto;
            cursor: default;
        }
        textarea:focus {
            outline: none;
        }

        .small-btn {
            padding: 5px 10px;
            font-size: 13px;
            border-radius: 8px;
            cursor: pointer;
            border: 1px solid #ccc;
            background-color: #f0f0f0;
        }

        .date-header {
            font-size: 20px;
            font-weight: bold;
            color: black;
            text-align: center;
            font-family: 'KG Simply the Best by Kimberly Geswein', cursive;
            user-select: none;
        }

        .fascia-text {
            font-weight: normal;
            font-size: 18px;
        }

        .cell-wrapper {
            position: relative;
            width: 100%;
            height: 100%;
        }

        .button-left {
            position: absolute;
            bottom: 4px;
            left: 4px;
        }

        .button-right {
            position: absolute;
            bottom: 4px;
            right: 4px;
            display: flex;
            gap: 4px;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>
                    <div class="date-header">
                        {{ \Illuminate\Support\Str::ucfirst(\Carbon\Carbon::parse($date)->translatedFormat('l d/m/Y')) }}
                    </div>
                </th>
                <th>Aula Boezio</th>
                <th>Aula Sant'Agostino</th>
                <th>Aula Bonazzi - Informatica</th>
                <th>Aula Visconti</th>
                <th>Aula San Siro</th>
                <th>Auditorium</th>
                <th>Sala Meeting</th>
            </tr>
        </thead>
        <tbody>
            @php
                $fasce = [
                    '9.00 - 11.00',
                    '11.00 - 13.00',
                    '14.00 - 16.00',
                    '16.00 - 18.00',
                    '18.00 - 20.00',
                    '20.00 - 22.00',
                ];
                $aule = [
                    'Boezio',
                    "Sant'Agostino",
                    'Bonazzi - Informatica',
                    'Visconti',
                    'San Siro',
                    'Auditorium',
                    'Sala Meeting',
                ];
                $data = $schedule->data ?? [];
            @endphp

            @foreach ($fasce as $fascia)
                <tr>
                    <td>
                        <div class="cell-wrapper">
                            <div class="fascia-text">{{ $fascia }}</div>
                            @if ($fascia === '20.00 - 22.00')
                                <div class="button-left">
                                    <button type="button" onclick="window.location.href='/dashboard'" class="small-btn">✖</button>
                                </div>
                                <div class="button-right">
                                    <button id="prevDayBtn" class="small-btn">←</button>
                                    <button id="nextDayBtn" class="small-btn">→</button>
                                </div>
                            @endif
                        </div>
                    </td>
                    @foreach ($aule as $aula)
                        <td>
                            <textarea readonly>{{ $data[$fascia][$aula] ?? '' }}</textarea>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        const prevDayBtn = document.getElementById('prevDayBtn');
        const nextDayBtn = document.getElementById('nextDayBtn');

        function changeDateBy(days) {
            const urlParams = new URLSearchParams(window.location.search);
            let dateStr = urlParams.get('date');
            if (!dateStr) {
                const today = new Date();
                dateStr = today.toISOString().split('T')[0];
            }
            const currentDate = new Date(dateStr);
            currentDate.setDate(currentDate.getDate() + days);
            const yyyy = currentDate.getFullYear();
            const mm = String(currentDate.getMonth() + 1).padStart(2, '0');
            const dd = String(currentDate.getDate()).padStart(2, '0');
            const newDateStr = `${yyyy}-${mm}-${dd}`;
            window.location.href = `?date=${newDateStr}`;
        }

        if (prevDayBtn) prevDayBtn.addEventListener('click', () => changeDateBy(-1));
        if (nextDayBtn) nextDayBtn.addEventListener('click', () => changeDateBy(1));

        // Gestione sessionStorage della data
        (function () {
            const today = new Date().toISOString().split('T')[0];
            const currentUrl = new URL(window.location.href);
            const urlDate = currentUrl.searchParams.get('date');
            const storedDate = sessionStorage.getItem('selectedDate');

            if (urlDate) {
                sessionStorage.setItem('selectedDate', urlDate);
            }

            if (!urlDate) {
                if (storedDate) {
                    window.location.href = '?date=' + storedDate;
                } else {
                    sessionStorage.setItem('selectedDate', today);
                    window.location.href = '?date=' + today;
                }
            }

            setInterval(() => {
                const now = new Date().toISOString().split('T')[0];
                const saved = sessionStorage.getItem('selectedDate');
                if (saved && now !== saved) {
                    sessionStorage.removeItem('selectedDate');
                    window.location.href = '?date=' + now;
                }
            }, 60000);
        })();
    </script>
</body>
</html>