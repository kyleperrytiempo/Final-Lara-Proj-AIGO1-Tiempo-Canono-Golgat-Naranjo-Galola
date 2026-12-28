
<x-app-layout>

    <div class="reports-page">

    <div class="reports-page">

        <div class="reports-layout">

            <!-- LEFT SIDE: FILTERS -->
            <aside class="report-panel filter-panel no-print">

                <h2>Report Filtering</h2>

                <div class="form-group">
                    <label for="reportType">Report Type</label>

                    <select id="reportType">
                        <option value="events">Events Report</option>
                        <option value="attendance">Attendance Report</option>
                        <option value="evaluations">Evaluation Report</option>
                    </select>
                </div>

                <!-- EVENT DATE FILTER -->
                <div class="form-group">
                    <label for="eventDate">Event Date</label>

                    <input type="date" id="eventDate">

                    <small>
                        Select a date to display records for events scheduled on that day.
                    </small>
                </div>

                <!-- ATTENDANCE STATUS -->
                <div class="form-group" id="attendanceStatusGroup">

                    <label for="attendanceStatus">
                        Attendance Status
                    </label>

                    <select id="attendanceStatus">
                        <option value="all">All Statuses</option>
                        <option value="Present">Present</option>
                        <option value="Absent">Absent</option>
                        <option value="Late">Late</option>
                        <option value="Excused">Excused</option>
                    </select>

                </div>

                <div class="filter-actions">

                    <button type="button"
                            class="btn btn-primary"
                            id="applyFilters">
                        Generate Report
                    </button>

                    <button type="button"
                            class="btn btn-light"
                            id="resetFilters">
                        Clear Filters
                    </button>

                </div>

            </aside>


            <!-- RIGHT SIDE: REPORT PREVIEW -->
            <main class="report-panel preview-panel">

                <div class="preview-toolbar no-print">

                    <span class="preview-label">
                        Report Preview
                    </span>

                    <button type="button"
                            class="btn btn-print"
                            id="printReport">
                        Print Report
                    </button>

                </div>


                <!-- PRINTABLE REPORT -->
                <section id="printableReport">

                    <header class="report-document-header">

                        <h2>SCHOOL ORGANIZATION EVENTS</h2>

                        <div class="report-divider"></div>

                    </header>


                    <!-- REPORT INFORMATION -->
                    <div class="report-document-info">

                        <h3 id="reportTitle">Events Report</h3>

                        <p>
                            <strong>Event Date:</strong>
                            <span id="selectedDateLabel">All Event Dates</span>
                        </p>

                        <p>
                            <strong>Generated:</strong>
                            <span id="generatedAt">
                                {{ now()->format('F d, Y h:i A') }}
                            </span>
                        </p>

                    </div>


                    <!-- SUMMARY CARDS -->
                    <div class="report-summary">

                        <div class="summary-card">
                            <span class="summary-number" id="totalRecords">0</span>
                            <span class="summary-caption" id="totalCaption">
                                Total Events
                            </span>
                        </div>

                        <div class="summary-card">
                            <span class="summary-number" id="summarySecond">0</span>
                            <span class="summary-caption" id="summarySecondCaption">
                                Locations
                            </span>
                        </div>

                        <div class="summary-card">
                            <span class="summary-number" id="summaryThird">₱0.00</span>
                            <span class="summary-caption" id="summaryThirdCaption">
                                Total Funds
                            </span>
                        </div>

                    </div>


                    <!-- EVENTS REPORT -->
                    <div class="report-table-wrap report-section"
                        data-report-section="events">

                        <table>

                            <thead>
                                <tr>
                                    <th>Event ID</th>
                                    <th>Event Name</th>
                                    <th>Event Date</th>
                                    <th>Location</th>
                                    <th>Funds</th>
                                </tr>
                            </thead>

                            <tbody id="eventsTableBody">

                                @forelse ($events as $event)

                                    <tr
                                        data-event-date="{{ \Carbon\Carbon::parse($event->event_date)->format('Y-m-d') }}"
                                        data-funds="{{ $event->funds ?? 0 }}"
                                    >
                                        <td>{{ $event->event_ID }}</td>
                                        <td>{{ $event->evnt_name }}</td>
                                        <td>
                                            {{ \Carbon\Carbon::parse($event->event_date)->format('M d, Y') }}
                                        </td>
                                        <td>{{ $event->location }}</td>
                                        <td>
                                            ₱{{ number_format($event->funds ?? 0, 2) }}
                                        </td>
                                    </tr>

                                @empty

                                    <tr class="empty-row">
                                        <td colspan="5">No event records found.</td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    <!-- ATTENDANCE REPORT -->
                    <div class="report-table-wrap report-section"
                        data-report-section="attendance"
                        hidden>

                        <table>

                            <thead>
                                <tr>
                                    <th>Attendance ID</th>
                                    <th>Member</th>
                                    <th>Event</th>
                                    <th>Event Date</th>
                                    <th>Attendance Date</th>
                                    <th>Status</th>
                                </tr>
                            </thead>

                            <tbody id="attendanceTableBody">

                                @forelse ($attendances as $attendance)

                                    <tr
                                        data-event-date="{{ optional($attendance->event)->event_date ? \Carbon\Carbon::parse($attendance->event->event_date)->format('Y-m-d') : '' }}"
                                        data-attendance-status="{{ $attendance->attd_status }}"
                                    >

                                        <td>{{ $attendance->attd_ID }}</td>

                                        <td>
                                            {{ optional($attendance->member)->fullname }}
                                        </td>

                                        <td>
                                            {{ optional($attendance->event)->evnt_name }}
                                        </td>

                                        <td>
                                            {{ optional($attendance->event)->event_date
                                                ? \Carbon\Carbon::parse($attendance->event->event_date)->format('M d, Y')
                                                : '—' }}
                                        </td>

                                        <td>
                                            {{ $attendance->attd_date
                                                ? \Carbon\Carbon::parse($attendance->attd_date)->format('M d, Y')
                                                : '—' }}
                                        </td>

                                        <td>{{ $attendance->attd_status }}</td>

                                    </tr>

                                @empty

                                    <tr class="empty-row">
                                        <td colspan="6">No attendance records found.</td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    <!-- EVALUATION REPORT -->
                    <div class="report-table-wrap report-section"
                        data-report-section="evaluations"
                        hidden>

                        <table>

                            <thead>
                                <tr>
                                    <th>Evaluation ID</th>
                                    <th>Member</th>
                                    <th>Event</th>
                                    <th>Event Date</th>
                                    <th>Rating</th>
                                    <th>Evaluation Date</th>
                                </tr>
                            </thead>

                            <tbody id="evaluationsTableBody">

                                @forelse ($evaluations as $evaluation)

                                    <tr
                                        data-event-date="{{ optional($evaluation->event)->event_date ? \Carbon\Carbon::parse($evaluation->event->event_date)->format('Y-m-d') : '' }}"
                                    >

                                        <td>{{ $evaluation->eval_ID }}</td>

                                        <td>
                                            {{ optional($evaluation->member)->fullname }}
                                        </td>

                                        <td>
                                            {{ optional($evaluation->event)->evnt_name }}
                                        </td>

                                        <td>
                                            {{ optional($evaluation->event)->event_date
                                                ? \Carbon\Carbon::parse($evaluation->event->event_date)->format('M d, Y')
                                                : '—' }}
                                        </td>

                                        <td>{{ $evaluation->rating }}</td>

                                        <td>
                                            {{ $evaluation->eval_date
                                                ? \Carbon\Carbon::parse($evaluation->eval_date)->format('M d, Y')
                                                : '—' }}
                                        </td>

                                    </tr>

                                @empty

                                    <tr class="empty-row">
                                        <td colspan="6">No evaluation records found.</td>
                                    </tr>

                                @endforelse

                            </tbody>

                        </table>

                    </div>


                    <!-- NO RESULTS MESSAGE -->
                    <p class="no-results" id="noResults" hidden>
                        No records match the selected event date and filters.
                    </p>


                    <!-- SIGNATURES -->
                    <footer class="report-signatures">

                        <div class="signature-line">
                            Prepared By
                        </div>

                        <div class="signature-line">
                            Approved By
                        </div>

                    </footer>

                </section>

            </main>

        </div>

    </div>

    @push('styles')
        <link rel="stylesheet" href="{{ asset('css/reports.css') }}">
    @endpush

    @push('scripts')
        <script src="{{ asset('js/reports.js') }}" defer></script>
    @endpush

</x-app-layout>

