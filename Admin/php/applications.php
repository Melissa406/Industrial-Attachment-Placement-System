<?php

require_once __DIR__ . '../../../student/php/db.php';

session_start();

//students
$TotalStudentsSql = 'SELECT COUNT(registration_number) AS total_students
                     FROM applications';

$TotalStudentsStatement = $pdo->query($TotalStudentsSql);

$StudentsResults = $TotalStudentsStatement->fetch(PDO::FETCH_ASSOC);

$TotalStudents = $StudentsResults['total_students'];

//applications
$TotalApplicationsSql = 'SELECT COUNT(*) AS total_applications
                     FROM applications';

$TotalApplicationsStatement = $pdo->query($TotalApplicationsSql);

$ApplicationResults = $TotalApplicationsStatement->fetch(PDO::FETCH_ASSOC);

$TotalApplications = $ApplicationResults['total_applications'];

//companies
$RegisteredCompaniesSql = 'SELECT COUNT(*) AS total_registered_companies
                           FROM institutions';

$RegisteredCompaniesStatement = $pdo->query($RegisteredCompaniesSql);

$CompanyResults = $RegisteredCompaniesStatement->fetch(PDO::FETCH_ASSOC);

$TotalCompanies = $CompanyResults['total_registered_companies'];

//Available Positions
$AvailablePositionsSql = 'SELECT COALESCE(SUM(maximum_capacity - occupied_capacity), 0) AS available_capacity
                          FROM institutions';

$AvailablePositionsStatement = $pdo->query($AvailablePositionsSql);

$PositionsResults = $AvailablePositionsStatement->fetch(PDO::FETCH_ASSOC);

$TotalCapacity = $PositionsResults['available_capacity'];

//pending applications
$TotalPendingSql = "SELECT COUNT(*) AS pending_applications
                    FROM organization_application
                    WHERE application_status = 'pending'";

$TotalPendingStatement = $pdo->query($TotalPendingSql);

$pendingResults = $TotalPendingStatement->fetch(PDO::FETCH_ASSOC);

$PendingApplications = $pendingResults['pending_applications'];

//approved applications
$TotalApprovedSql = "SELECT COUNT(*) AS approved_applications
                    FROM organization_application
                    WHERE application_status = 'approved'";

$TotalApprovedStatement = $pdo->query($TotalApprovedSql);

$ApprovedResults = $TotalApprovedStatement->fetch(PDO::FETCH_ASSOC);

$ApprovedApplications = $ApprovedResults['approved_applications'];
