<!DOCTYPE html>
<html lang="it">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Orario Admin</title>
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
        th, td {
            border: 1px solid #ccc;
            padding: 5px;
            vertical-align: top;
            overflow: hidden;
            font-size: 18px;
            text-align: center;
        }
        thead tr:first-child {
            background-color: #d0ebff; /* azzurro */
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
    padding: 0;
    line-height: 1.05;
    font-size: 14px;
    font-family: "Arial", sans-serif;
    text-align: center;
}
        .action-buttons {
            position: absolute;
            bottom: 5px;
            left: 5px;
            right: 5px;
            display: flex;
            justify-content: space-between;
        }
        .action-buttons button {
            padding: 6px 12px;
            font-size: 16px;
            cursor: pointer;
            border-radius: 10px;
        }
        .date-container {
            display: flex;
            flex-direction: column;
            align-items: center;
        }
        .weekday-label {
            font-weight: bold;
            font-size: 16px;
            text-align: center;
        }
        .action-wrapper {
            position: relative;
            height: 100%;
        }
        #datePicker {
            padding: 4px 8px;
            font-size: 16px;
            border-radius: 10px;
            border: 1px solid #ccc;
            font-family: inherit;
        }
    </style>
</head>
<body>
    <table>
        <thead>
            <tr>
                <th>
                    <div class="date-container">
                        <input type="date" id="datePicker" value="{{ $date }}" />
                        <div class="weekday-label" id="weekdayLabel"></div>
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
                $data = $schedule->data; // array decodificato passato dal controller
            @endphp

            @foreach ($fasce as $fascia)
                <tr>
                    <td style="vertical-align: middle;">
                        @if ($fascia === '20.00 - 22.00')
                            <div class="action-wrapper">
                                <div>{{ $fascia }}</div>
                                <div class="action-buttons">
                                    <form method="GET" action="/dashboard">
                                        <button type="submit">X</button>
                                    </form>
                                    <button id="saveBtn">Salva</button>
                                </div>
                            </div>
                        @else
                            <div style="display: flex; justify-content: center; align-items: center; height: 100%;">
                                {{ $fascia }}
                            </div>
                        @endif
                    </td>
                    @foreach ($aule as $aula)
                        <td>
                            <textarea name="data[{{ $fascia }}][{{ $aula }}]">{{ $data[$fascia][$aula] ?? '' }}</textarea>
                        </td>
                    @endforeach
                </tr>
            @endforeach
        </tbody>
    </table>

    <script>
        const saveBtn = document.getElementById('saveBtn');
        const datePicker = document.getElementById('datePicker');
        const weekdayLabel = document.getElementById('weekdayLabel');

        function updateWeekdayLabel() {
            const date = new Date(datePicker.value);
            const options = { weekday: 'long' };
            weekdayLabel.textContent = date.toLocaleDateString('it-IT', options);
        }

        updateWeekdayLabel();

        datePicker.addEventListener('change', () => {
            const newDate = datePicker.value;
            window.location.href = `?date=${newDate}`;
        });

        if (saveBtn) {
            saveBtn.addEventListener('click', () => {
                const textareas = document.querySelectorAll('textarea');
                const data = {};

                textareas.forEach(textarea => {
                    const name = textarea.name.match(/data\[(.*?)\]\[(.*?)\]/);
                    if (name) {
                        const [_, fascia, aula] = name;
                        if (!data[fascia]) {
                            data[fascia] = {};
                        }
                        data[fascia][aula] = textarea.value;
                    }
                });

                fetch('/admin/schedule/save', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': '{{ csrf_token() }}'
                    },
                    body: JSON.stringify({
                        date: datePicker.value,
                        data: data
                    })
                })
                .then(res => res.json())
                .then(res => alert(res.message))
                .catch(err => console.error(err));
            });
        }
    </script>
</body>
</html>