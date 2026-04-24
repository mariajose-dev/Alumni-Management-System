<?php
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $reportType = $_POST['reportType'];

    // Database connection
    $conn = new mysqli("localhost", "root", "", "mini_ams");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }

    $query = ""; // Default empty query
    $filename = "";

    // Determine the report type and set queries and filename
    switch ($reportType) {
        case 'event_report':
            $activequery = "SELECT Event_name,Event_date,Event_loc,Executive_id FROM tbl_event WHERE status=1";
            $inactivequery = "SELECT Event_name,Event_date,Event_loc,Executive_id FROM tbl_event WHERE status=0";
            $filename = "Event_Report.pdf";
            break;
        case 'course_report':
            $activequery = "SELECT Course_id,Course_name,Dept_id FROM tbl_course WHERE status=1";
            $inactivequery = "SELECT Course_id,Course_name,Dept_id FROM tbl_course WHERE status=0";
            $filename = "Course_Report.pdf";
            break;
        case 'alumni_report':
            $query = "SELECT * FROM tbl_alumni";
            $filename = "Alumni_Report.pdf";
            break;
        case 'batch_report':
            $activequery = "SELECT Batch_id,Batch_duration,Batch_name FROM tbl_batch WHERE status=1";
            $inactivequery = "SELECT Batch_id,Batch_duration,Batch_name FROM tbl_batch WHERE status=0";
            $filename = "Batch_Report.pdf";
            break;
        case 'announce_report':
                $activequery = "SELECT Title,Posted_by_type FROM tbl_announcement WHERE status=1";
                $inactivequery = "SELECT Title,Posted_by_type FROM tbl_announcement WHERE status=0";
                $filename = "Announcement_Report.pdf";
                break;
        default:
            echo "Invalid report type.";
            $conn->close();
            exit;
    }

    require(__DIR__ . '/fpdf/fpdf.php');

    // Helper function to render tables with dynamic column widths
    function renderTable($pdf, $result)
    {
        // Dynamically calculate column widths
        $header = $result->fetch_fields();
        $colWidths = [];

        // Calculate header widths
        foreach ($header as $col) {
            $maxWidth = $pdf->GetStringWidth($col->name) + 10; // Header width
            $colWidths[$col->name] = $maxWidth;
        }

        // Calculate maximum data widths
        $result->data_seek(0); // Reset pointer to the first record
        while ($row = $result->fetch_assoc()) {
            foreach ($row as $key => $value) {
                $colWidth = $pdf->GetStringWidth($value) + 10; // Data width
                if ($colWidth > $colWidths[$key]) {
                    $colWidths[$key] = $colWidth; // Update column width if data is wider
                }
            }
        }

        // Render headers
        foreach ($header as $col) {
            $pdf->Cell($colWidths[$col->name], 10, $col->name, 1, 0, 'C');
        }
        $pdf->Ln();

        // Render rows
        $result->data_seek(0); // Reset pointer to re-read rows
        while ($row = $result->fetch_assoc()) {
            foreach ($row as $key => $value) {
                if ($pdf->GetStringWidth($value) > $colWidths[$key]) {
                    // Use MultiCell for wrapping if the text is too wide
                    $x = $pdf->GetX();
                    $y = $pdf->GetY();
                    $pdf->MultiCell($colWidths[$key], 10, $value, 1);
                    $pdf->SetXY($x + $colWidths[$key], $y);
                } else {
                    $pdf->Cell($colWidths[$key], 10, $value, 1, 0);
                }
            }
            $pdf->Ln();
        }
    }

    // Initialize the PDF
    $pdf = new FPDF();
    $pdf->AddPage();
    $pdf->SetFont('Arial', 'B', 12);

    // Handle Event Reports (Active and Inactive)
    if ($reportType === 'event_report' || $reportType === 'course_report' || $reportType === 'batch_report'|| $reportType === 'announce_report') {
        // Active Events
        $result = $conn->query($activequery);
        if (!$result) {
            die("Error in query: " . $conn->error);
        }

        $pdf->Cell(0, 10, 'Active', 0, 1, 'C');
        $pdf->Ln(5);

        if ($result->num_rows > 0) {
            renderTable($pdf, $result); // Use helper function
        } else {
            $pdf->Cell(0, 10, 'No active records found.', 0, 1);
        }
        $result->close();

        // Inactive Events
        $result = $conn->query($inactivequery);
        if (!$result) {
            die("Error in query: " . $conn->error);
        }

        $pdf->Cell(0, 10, 'Inactive', 0, 1, 'C');
        $pdf->Ln(5);

        if ($result->num_rows > 0) {
            renderTable($pdf, $result); // Use helper function
        } else {
            $pdf->Cell(0, 10, 'No inactive records found.', 0, 1);
        }
        $result->close();
    } else {
        // Generic Report Handling (Course, Alumni, Batch)
        $result = $conn->query($query);
        if (!$result) {
            die("Error in query: " . $conn->error);
        }

        $pdf->Cell(0, 10, ucfirst(str_replace('_', ' ', $reportType)), 0, 1, 'C');
        $pdf->Ln(10);

        if ($result->num_rows > 0) {
            renderTable($pdf, $result); // Use helper function
        } else {
            $pdf->Cell(0, 10, 'No data found for the selected report.', 0, 1);
        }
        $result->close();
    }

    // Output the PDF file
    $pdf->Output('D', $filename);

    $conn->close();
}
?>
