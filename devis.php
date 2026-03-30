<?php

session_start();
include_once '_fonctions.inc.php';

$codeUtilisateur = $_SESSION["utilisateur"]["codeUtilisateur"];
$client = $_SESSION["utilisateur"];
$codeReservation = $_SESSION["codeReservation"];
$detailDeUneReservation = obtenirDetailDeUneReservationPourUnClient($codeUtilisateur, $codeReservation);
$resa = $detailDeUneReservation[0];
if (devisExistePourUneReservationPourUnClient($codeUtilisateur, $codeReservation) === false){
    creationDevisPourUneReservation($codeReservation);
}

$detailDeUnDevis = obtenirDetailDeUnDevisPourUnClient($codeUtilisateur, $codeReservation);
$codeDevis = $detailDeUnDevis["codeDevis"];//la variable devra contenir le code devis de la réservation concernée

require('fpdf184/fpdf.php');
$pdf = new FPDF();
$pdf->SetTitle("Votre devis numéro " . $codeDevis . " du " . date('d-m-Y'), true);
$pdf->AddPage();
$pdf->Image(PATH_APP . "/img/logo-tholdi.png", null, null, 30, 30);

//Information Tholdi
$pdf->SetXY(50, 10);
$pdf->SetFont('Times', 'B', 24);
$pdf->SetXY(50, 20);
$pdf->Cell(0, 0, 'THOLDI', 0, 0, "R");
$pdf->SetXY(50, 30);
$pdf->SetFont('Times', 'B', 16);
$pdf->Cell(0, 0, '24 RUE DE LA SOURCE', 0, 0, "R");
$pdf->SetXY(50, 40);
$pdf->Cell(0, 0, 'GENEVILLIERS CDX02 95036', 0, 0, "R");
$pdf->SetY(60);
$pdf->Line($pdf->GetX(), $pdf->GetY(), $pdf->GetX() + 200, $pdf->GetY());

//Information client
$pdf->SetXY(10, 65);
$pdf->Cell(0, 0, "Raison sociale :" . $client["raisonSociale"], 0, 0, "L");
$pdf->SetXY(10, 70);
$pdf->Cell(0, 0, "Votre Contact :" . $client["contact"], 0, 0, "L");

//Lieu et date
$pdf->SetY(65);
$pdf->Cell(0, 0, $client["ville"], 0, 0, "R"); //A REMPLACER PAR LE PORT CONCERNE
$pdf->SetY(70);
$pdf->Cell(0, 0, "Le " . date('d-m-Y'), 0, 0, "R");
$pdf->SetY(90);
$pdf->SetFillColor(200, 220, 255);

//Information Devis
$pdf->Cell(0, 10, "Num Devis : " . $codeDevis, 1, 0, "L", 1);

//Lignes de réservations
$pdf->SetXY(10, 120);
$header = array("Type container", "Quantite reservee", "Tarif Jour", "Nb jour", "Montant");
$pdf->SetFillColor(255, 0, 0);

$pdf->SetTextColor(255);
$pdf->SetDrawColor(128, 0, 0);
$pdf->SetLineWidth(.3);
$pdf->SetFont('', 'B');

// En-tête
$w = array(37, 37, 37, 37, 37);
$pdf->SetFont('Arial', 'B', 12);
for ($i = 0; $i < count($header); $i++) {
    $pdf->Cell($w[$i], 20, $header[$i], 1, 0, 'C', true);
}
$pdf->Ln();

$pdf->SetFillColor(224,235,255);
$pdf->SetTextColor(0);
$pdf->SetFont('');

define('EURO', chr(128));
$totalHT = 0;
$fill = false;

foreach ($detailDeUneReservation as $ligneDeReservation){
//$pdf->Cell($w<[0], 6, $ligneDeReservation["libelleTypeContainer"], 'LR', 0, "L");
//$pdf->Cell($w<[1], 6, $ligneDeReservation["qteReserver"], 'LR', 0, "C");
//$pdf->Cell($w[2], 6, number_format($ligneDeReservation)["tarifJour"], $fill);
//$pdf->Cell($w[2], 6, number_format($ligneDeReservation)["nombreDeJourDeLocation"], $fill);
//$pdf->Cell($w[2], 6, number_format($ligneDeReservation)["montantLigneDeReservation"], $fill);
//$pdf->Ln();
//$fill =!$fill;

    $typeContainer = $ligneDeReservation["libelleTypeContainer"];

    $quantite = $ligneDeReservation["qteReserver"];
    $tarifJour = $ligneDeReservation["tarifJour"];
    $nbJour = $ligneDeReservation["nombreDeJourDeLocation"];
    $montant = $quantite * $tarifJour * $nbJour;

    $pdf->Cell($w[0], 12, $typeContainer, 1, 0, 'C', $fill);
    $pdf->Cell($w[1], 12, $quantite, 1, 0, 'C', $fill);
    $pdf->Cell($w[2], 12, number_format($tarifJour, 2 ,',',' '). EURO, 1, 0, 'C', $fill);
    $pdf->Cell($w[3], 12, $nbJour, 1, 0, 'C', $fill);
    $pdf->Cell($w[4], 12, number_format($montant,2,',',' ').EURO, 1, 0, 'C', $fill);
    $pdf->Ln();

    $fill = !$fill; // alterner la couleur

    //$totalHT += $montant;
    //
    // $tva = 0.20; // 20 %

    //$montantTVA = $totalHT * $tva;
    //$totalTTC = $totalHT + $montantTVA;
    //
    //$pdf->Ln(10);
    //$pdf->SetFont('Arial','',12);
    //$pdf->Cell(148,10,"Montant HT",1,0,'R');
    //$pdf->Cell(37,10,number_format($totalHT,2,',',' ')." €",1,1,'C');
    //
    //$pdf->Cell(148,10,"TVA (20%)",1,0,'R');
    //$pdf->Cell(37,10,number_format($montantTVA,2,',',' ')." €",1,1,'C');
    //
    //$pdf->SetFont('Arial','B',12);
    //$pdf->Cell(148,10,"Montant TTC",1,0,'R');
    //$pdf->Cell(37,10,number_format($totalTTC,2,',',' ')." €",1,1,'C');

    }

    $pdf->Cell(array_sum($w));
    $pdf->Ln();

    //tableau de lignes de réservation

    //Montant HT
    $pdf->SetXY($pdf->getX() + 100, $pdf->GetY());
    $pdf->cell(50, 15, "Montant total HT", 1, 0, 'R', false);
    $pdf->SetXY($pdf->GetX(), $pdf->GetY());
    $pdf->Cell(37, 15, $detailDeUnDevis["montantDevis"] . EURO, 1, 0, 'R', false);
    $pdf->Ln();
    //Montant TVA
    $pdf->SetXY($pdf->getX() + 100, $pdf->GetY());
    $pdf->cell(50, 15, "TVA (20.6%)", 1, 0, 'R', false);
    $pdf->SetXY($pdf->GetX(), $pdf->GetY());
    $tva = $detailDeUnDevis["montantDevis"] * 20.6;
    $pdf->Cell(37, 15, $tva . EURO, 1, 0, 'R', false);
    $pdf->Ln();
    //Montant TVA
    $pdf->SetXY($pdf->getX() + 100, $pdf->GetY());
    $pdf->cell(50, 15, "Montant TTC)", 1, 0, 'R', false);
    $pdf->SetXY($pdf->GetX(), $pdf->GetY());
    $ttc = $tva + $detailDeUnDevis["montantDevis"];
    $pdf->Cell(37, 15, $ttc . EURO, 1, 0, 'R', false);
    $pdf->Ln();

$pdf->Output();