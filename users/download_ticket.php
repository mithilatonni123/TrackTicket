<?php
session_start();
require('fpdf/fpdf.php');
require('phpqrcode/qrlib.php');
include '../includes/db.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['booking_id'])) {
    die("Unauthorized access...");
}

$user_id = $_SESSION['user_id'];
$booking_id = $_GET['booking_id'];
$ref_code = "by_SB...  " . str_pad($booking_id, 4, '0', STR_PAD_LEFT);

// Fetch booking data
$stmt = $conn->prepare("
    SELECT u.name AS user_name,
           t.name AS train_name, t.from_station, t.to_station, t.departure_time,
           b.journey_date, b.seats_booked,
           c.class_name, c.fare, b.payment_status
    FROM bookings b
    JOIN users u ON b.user_id = u.id
    JOIN trains t ON b.train_id = t.id
    JOIN train_classes c ON b.class_id = c.id
    WHERE b.id = ? AND b.user_id = ?
");
$stmt->bind_param("ii", $booking_id, $user_id);
$stmt->execute();
$data = $stmt->get_result()->fetch_assoc();

if (!$data) die("Booking not found.");
if ($data['payment_status'] !== 'paid') { http_response_code(403); exit("Complete demo payment before downloading the ticket."); }

$total = $data['fare'] * $data['seats_booked'];
$qr_text = "Ticket Ref: $ref_code\nTrain: {$data['train_name']}\nClass: {$data['class_name']}\nDate: {$data['journey_date']}";
$qr_file = sys_get_temp_dir() . DIRECTORY_SEPARATOR . "ottms_ticket_" . $user_id . "_" . $booking_id . "_" . bin2hex(random_bytes(6)) . ".png";
QRcode::png($qr_text, $qr_file, QR_ECLEVEL_L, 3);

// Build PDF
$pdf = new FPDF('P', 'mm', 'A4');
$pdf->AddPage();

// Header
$pdf->SetFont('Arial','B',20);
$pdf->SetTextColor(33, 37, 41);
$pdf->Cell(0,10,"Train Ticket - OTTMS",0,1,'C');

$pdf->SetFont('Arial','B',12);
$pdf->SetTextColor(100, 100, 100);
$pdf->Cell(0,8,$ref_code,0,1,'C');

$pdf->Ln(5);
$pdf->SetTextColor(0,0,0);

// Ticket Box
$pdf->SetDrawColor(180,180,180);
$pdf->SetFillColor(245,245,245);
$pdf->Rect(10, 35, 190, 110, 'DF');

$pdf->SetFont('Arial','',12);
$pdf->SetXY(15, 40);
$pdf->Cell(50,10,'Passenger Name:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,$data['user_name'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->SetX(15);
$pdf->Cell(50,10,'Train:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,$data['train_name'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->SetX(15);
$pdf->Cell(50,10,'From:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(50,10,$data['from_station'],0,0);
$pdf->SetFont('Arial','',12);
$pdf->Cell(25,10,'To:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(40,10,$data['to_station'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->SetX(15);
$pdf->Cell(50,10,'Departure Time:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,$data['departure_time'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->SetX(15);
$pdf->Cell(50,10,'Journey Date:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,$data['journey_date'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->SetX(15);
$pdf->Cell(50,10,'Class:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,$data['class_name'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->SetX(15);
$pdf->Cell(50,10,'Seats Booked:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,$data['seats_booked'],0,1);

$pdf->SetFont('Arial','',12);
$pdf->SetX(15);
$pdf->Cell(50,10,'Total Fare:',0,0);
$pdf->SetFont('Arial','B',12);
$pdf->Cell(80,10,'BDT ' . number_format($total, 2),0,1);

// Add QR
$pdf->Image($qr_file, 155, 105, 40, 40);

// Footer
$pdf->SetY(160);
$pdf->SetFont('Arial','I',10);
$pdf->SetTextColor(120, 120, 120);
$pdf->Cell(0,10,'Scan QR to verify this ticket. Printed via OTTMS.',0,1,'C');

// Output PDF
$pdf->Output('D', 'ticket_'.$booking_id.'.pdf');
if (file_exists($qr_file)) unlink($qr_file);
?>
