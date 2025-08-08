<?php

use Libs\Database;


function getInsuranceSummary($db)
{
	return $db->select("
                SELECT ISNULL(COUNT(DISTINCT mx_insuarence_application.id), 0) AS total_insurance_applications,
    ISNULL(COUNT(DISTINCT CASE WHEN mx_insuarance_status.id != 1 THEN mx_insuarence_application.id END), 0) AS total_push_axa,
               ISNULL(COUNT(DISTINCT CASE WHEN (mx_insuarence_application.int_pushed_to_axa = 1  AND mx_insuarance_status.id != 1) THEN mx_insuarence_application.id END), 0) AS axa,
               ISNULL(COUNT(DISTINCT CASE WHEN mx_insuarence_policy.int_pushed_to_zic = 1 THEN mx_insuarence_application.id END), 0) AS zic,
               ISNULL(COUNT(DISTINCT CASE WHEN (mx_insuarence_application.int_pushed_to_axa = 0  AND mx_insuarance_status.id != 1) THEN mx_insuarence_application.id END), 0) AS failed_axa,
               ISNULL(COUNT(DISTINCT CASE WHEN mx_insuarence_policy.int_pushed_to_zic = 0 THEN mx_insuarence_application.id END), 0) AS failed_zic,
               ISNULL(COUNT(DISTINCT mx_insuarence_policy.id), 0) AS total_pushed_to_zic
        FROM mx_insuarence_application
                 JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
                 JOIN mx_destination ON mx_insuarence_application.opt_mx_destination_id = mx_destination.id
                 JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
                 JOIN mx_nationality ON mx_applicant.opt_mx_nationality_id = mx_nationality.id
                 LEFT JOIN mx_insuarance_status ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
                 LEFT JOIN mx_insuarance_application_status ON mx_insuarence_application.opt_mx_insuarance_application_status_id = mx_insuarance_application_status.id
                 LEFT JOIN mx_insuarence_policy ON mx_insuarence_application.int_policy_id = mx_insuarence_policy.int_policy_id
            ");
}
function getTodayPaymentSummary($db)
{
	return $db->select("SELECT 'Today' AS Period,
            ROUND(ISNULL(SUM(mx_payment.dbl_amount), 0), 2) AS [today_amount]
        FROM mx_payment
         JOIN mx_payment_status ON mx_payment.opt_mx_payment_status_id = mx_payment_status.id
         JOIN mx_insuarence_application ON mx_payment.opt_mx_insuarence_application_id = mx_insuarence_application.id
        JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
        JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
         LEFT JOIN mx_payment_type ON mx_payment.opt_mx_payment_type_id = mx_payment_type.id
         LEFT JOIN mx_payment_provider ON mx_payment.opt_mx_payment_provider_id = mx_payment_provider.id
         LEFT JOIN mx_invoice ON mx_payment.opt_mx_invoice_id = mx_invoice.id
       WHERE mx_payment.opt_mx_payment_status_id = 1  AND 
    mx_payment.dat_added_date >= CAST(SYSDATETIME() AS DATE)
    AND mx_payment.dat_added_date < DATEADD(DAY, 1, CAST(SYSDATETIME() AS DATE))");
}


function getArrivedVisitorsToday(Database $db)
{
	return $db->select("SELECT
        CONVERT(DATE, l.dat_added_date) AS Date,
        ISNULL(COUNT(DISTINCT l.opt_mx_application_id), 0) AS ArrivedVisitorsToday
    FROM
        mx_insuarance_application_log l
            JOIN
        mx_insuarence_application a ON l.opt_mx_application_id = a.id
    WHERE
        l.opt_mx_insuarance_status_id = 4 -- Assuming this status is for arrived visitors
        AND l.dat_added_date >= CAST(GETDATE() AS DATE)
  AND l.dat_added_date  < DATEADD(DAY, 1, CAST(GETDATE() AS DATE))
    GROUP BY
        CONVERT(DATE, l.dat_added_date)
    ORDER BY
        Date;");
}
function getMonthlyPaymentSummary($db)
{

	return $db->select("SELECT 'Monthly' AS Period,
    ROUND(ISNULL(SUM(mx_payment.dbl_amount), 0), 2) AS [monthly_insurance]
        FROM mx_payment
         JOIN mx_payment_status ON mx_payment.opt_mx_payment_status_id = mx_payment_status.id
         JOIN mx_insuarence_application ON mx_payment.opt_mx_insuarence_application_id = mx_insuarence_application.id
        JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
        JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
         LEFT JOIN mx_payment_type ON mx_payment.opt_mx_payment_type_id = mx_payment_type.id
         LEFT JOIN mx_payment_provider ON mx_payment.opt_mx_payment_provider_id = mx_payment_provider.id
         LEFT JOIN mx_invoice ON mx_payment.opt_mx_invoice_id = mx_invoice.id
        WHERE YEAR(mx_payment.dat_added_date) = YEAR(CAST(SYSDATETIME()  AS datetime)) AND MONTH(mx_payment.dat_added_date) = MONTH(SYSDATETIME()) AND mx_payment.opt_mx_payment_status_id = 1");
}

function getAllPaidApplicationToday($db)
{

	return $db->select("SELECT
            sum(mx_insuarence_application.int_beneficiary_count) AS TotalPaidApplicationsToday
        FROM mx_payment
            JOIN mx_insuarence_application ON mx_payment.opt_mx_insuarence_application_id = mx_insuarence_application.id
        join mx_invoice on mx_payment.opt_mx_invoice_id = mx_invoice.id
        WHERE mx_payment.dat_added_date >= CAST(GETDATE() AS DATE)
          AND mx_payment.dat_added_date  < DATEADD(DAY, 1, CAST(GETDATE() AS DATE))
");
}

function getTotalApplicationsToday($db)
{

	return $db->select("SELECT COUNT(DISTINCT mx_insuarence_application.id) AS TotalApplicationsToday
FROM mx_insuarence_application
         JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
         JOIN mx_passport ON mx_insuarence_application.opt_mx_passport_id = mx_passport.id
         LEFT JOIN mx_insuarence_policy
                   ON mx_insuarence_application.int_policy_id = mx_insuarence_policy.int_policy_id
         JOIN mx_destination ON mx_insuarence_application.opt_mx_destination_id = mx_destination.id
         JOIN mx_insuarance_application_status
              ON mx_insuarence_application.opt_mx_insuarance_application_status_id =
                 mx_insuarance_application_status.id
         LEFT JOIN mx_insuarance_status
                   ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
         JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
         JOIN mx_nationality ON mx_applicant.opt_mx_nationality_id = mx_nationality.id
         JOIN mx_state ON mx_insuarence_application.opt_mx_state_id = mx_state.id
WHERE mx_insuarence_application.dat_added_date >= CAST(GETDATE() AS DATE)
  AND mx_insuarence_application.dat_added_date < DATEADD(DAY, 1, CAST(GETDATE() AS DATE))");
}
function getTotalApplications($db)
{

	return $db->select("SELECT COUNT(DISTINCT mx_insuarence_application.id) AS TotalApplications
FROM mx_insuarence_application
         JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
         JOIN mx_passport ON mx_insuarence_application.opt_mx_passport_id = mx_passport.id
         LEFT JOIN mx_insuarence_policy
                   ON mx_insuarence_application.int_policy_id = mx_insuarence_policy.int_policy_id
         JOIN mx_destination ON mx_insuarence_application.opt_mx_destination_id = mx_destination.id
         JOIN mx_insuarance_application_status
              ON mx_insuarence_application.opt_mx_insuarance_application_status_id =
                 mx_insuarance_application_status.id
         LEFT JOIN mx_insuarance_status
                   ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
         JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
         JOIN mx_nationality ON mx_applicant.opt_mx_nationality_id = mx_nationality.id
         JOIN mx_state ON mx_insuarence_application.opt_mx_state_id = mx_state.id

WHERE mx_insuarence_application.dat_added_date >= DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()), 0)
  AND mx_insuarence_application.dat_added_date < DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()) + 1, 0)");
}
function getTotalPaidApplications(Database $db)
{
	return $db->select("SELECT
            sum(mx_insuarence_application.int_beneficiary_count) AS TotalPaidApplications
        FROM mx_payment
            JOIN mx_insuarence_application ON mx_payment.opt_mx_insuarence_application_id = mx_insuarence_application.id
        join mx_invoice on mx_payment.opt_mx_invoice_id = mx_invoice.id
        WHERE mx_payment.dat_added_date >= DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()), 0)
          AND mx_payment.dat_added_date  < DATEADD(MONTH, DATEDIFF(MONTH, 0, GETDATE()) + 1, 0)");
}
function getExpectedVisitors(Database $db)
{
	return $db->select("SELECT
    MONTH(dat_start_date) AS Month,
    YEAR(dat_start_date) AS Year,
    COUNT(*) AS ExpectedVisitors
FROM
    mx_insuarence_application
WHERE
    opt_mx_insuarance_application_status_id = 3 and opt_mx_insuarance_status_id in (2,3,4) 
  AND YEAR(dat_start_date) = YEAR(GETDATE())
  AND MONTH(dat_start_date) = MONTH(GETDATE())
GROUP BY
    YEAR(dat_start_date),
    MONTH(dat_start_date)
ORDER BY
    Year,
    Month;
");
}
function getExpectedVisitorsNextMonth(Database $db)
{
	return $db->select("SELECT
        MONTH(dat_start_date) AS Month,
        YEAR(dat_start_date) AS Year,
        COUNT(*) AS ExpectedVisitorsNextMonth
    FROM
        mx_insuarence_application
    WHERE
        opt_mx_insuarance_application_status_id = 3 AND opt_mx_insuarance_status_id != 10
      AND YEAR(dat_start_date) = YEAR(DATEADD(MONTH, 1, GETDATE()))
      AND MONTH(dat_start_date) = MONTH(DATEADD(MONTH, 1, GETDATE()))
    GROUP BY
        YEAR(dat_start_date),
        MONTH(dat_start_date)
    ORDER BY
        Year,
        Month;
    ");
}
function getArrivedVisitors(Database $db)
{
	return $db->select("SELECT
    MONTH(l.dat_added_date) AS Month,
    YEAR(l.dat_added_date) AS Year,
    ISNULL(COUNT(distinct l.opt_mx_application_id), 0) AS ArrivedVisitors
FROM
    mx_insuarance_application_log l
        JOIN
    mx_insuarence_application a ON l.opt_mx_application_id = a.id
WHERE
    l.opt_mx_insuarance_status_id = 4 -- Assuming this status is for arrived visitors
  AND YEAR(l.dat_added_date) = YEAR(GETDATE())
  AND MONTH(l.dat_added_date) = MONTH(GETDATE())
GROUP BY
    YEAR(l.dat_added_date),
    MONTH(l.dat_added_date)
ORDER BY
    Year,
    Month;
");
}
function getDepartedVisitors(Database $db)
{
	return $db->select("SELECT
    MONTH(l.dat_added_date) AS Month,
    YEAR(l.dat_added_date) AS Year,
    ISNULL(COUNT(distinct l.opt_mx_application_id), 0) AS DepartedVisitors
FROM
    mx_insuarance_application_log l
        JOIN
    mx_insuarence_application a ON l.opt_mx_application_id = a.id
WHERE
    l.opt_mx_insuarance_status_id = 5 -- Assuming this status is for arrived visitors
  AND YEAR(l.dat_added_date) = YEAR(GETDATE())
  AND MONTH(l.dat_added_date) = MONTH(GETDATE())
GROUP BY
    YEAR(l.dat_added_date),
    MONTH(l.dat_added_date)
ORDER BY
    Year,
    Month;
");
}

function getIndividualApplicationDetails(Database $db)
{
	return $db->select("SELECT
    mx_insurance_type.txt_name AS [Insurance Type],
    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS DECIMAL(10, 1)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS DECIMAL(10, 1)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS VARCHAR)
        END AS Id_Infants,
    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS DECIMAL(10, 1)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS DECIMAL(10, 1)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS VARCHAR)
        END AS Id_Children,
    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS DECIMAL(10, 1)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS DECIMAL(10, 1)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS VARCHAR)
        END AS Id_Adults
FROM
    mx_insuarence_application
        JOIN
    mx_insurance_type
    ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
        JOIN
    mx_applicant
    ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
WHERE
    mx_insurance_type.id = 1
GROUP BY
    mx_insurance_type.txt_name");
}
function getFamilyApplicationDetails(Database $db)
{
	return $db->select("SELECT
    mx_insurance_type.txt_name AS [Insurance Type],
    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS DECIMAL(10, 1)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS DECIMAL(10, 1)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS VARCHAR)
        END AS Fa_Infants,
    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS DECIMAL(10, 1)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS DECIMAL(10, 1)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS VARCHAR)
        END AS Fa_Children,
    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS DECIMAL(10, 1)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS DECIMAL(10, 1)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS VARCHAR)
        END AS Fa_Adults
FROM
    mx_insuarence_application
        JOIN
    mx_insurance_type
    ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
        JOIN
    mx_applicant
    ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
WHERE
    mx_insurance_type.id = 2
GROUP BY
    mx_insurance_type.txt_name;
");
}
function getGroupApplicationDetails(Database $db)
{
	return $db->select("SELECT
    mx_insurance_type.txt_name AS [Insurance Type],
    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS DECIMAL(18, 2)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS DECIMAL(18, 2)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) < 3, 1, 0)) AS VARCHAR)
        END AS Gr_Infants,

    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS DECIMAL(18, 2)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS DECIMAL(18, 2)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) BETWEEN 3 AND 17, 1, 0)) AS VARCHAR)
        END AS Gr_Children,

    CASE
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) >= 1000000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS DECIMAL(18, 2)) / 1000000, 'N1') + 'M'
        WHEN SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) >= 1000 THEN
            FORMAT(CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS DECIMAL(18, 2)) / 1000, 'N1') + 'K'
        ELSE CAST(SUM(IIF(DATEDIFF(YEAR, mx_applicant.dat_date_of_birth, GETDATE()) >= 18, 1, 0)) AS VARCHAR)
        END AS Gr_Adults
FROM
    mx_insuarence_application
        JOIN
    mx_insurance_type
    ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
        JOIN
    mx_applicant
    ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
WHERE
    mx_insurance_type.id = 3
GROUP BY
    mx_insurance_type.txt_name
");
}


function getInsurance_type(Database $db)
{
	return $db->select("SELECT
    mx_insurance_type.txt_name AS insurance_type,
    COUNT(mx_insuarence_application.id) AS application_count
FROM
    mx_insuarence_application
        JOIN
    mx_insurance_type
    ON
        mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
GROUP BY
    mx_insurance_type.txt_name
ORDER BY
    application_count DESC;");
}
function getTop5Applications(Database $db)
{
	return $db->select("SELECT TOP 5
       mx_country.txt_name AS Nation,
       mx_country.txt_country_flag AS Flag,
       COUNT(mx_insuarence_application.id) AS applications
    FROM
       mx_insuarence_application 
    JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
    JOIN mx_nationality ON mx_applicant.opt_mx_nationality_id = mx_nationality.id
    JOIN mx_country ON mx_nationality.opt_mx_country_id = mx_country.id
GROUP BY
    mx_country.txt_name, mx_country.txt_country_flag
ORDER BY
    applications DESC");
}
function getApplication_Types(Database $db)
{
	return $db->select("SELECT
    COUNT(CASE WHEN mx_insurance_type.id = 1 THEN 1 END) AS Individual,
    COUNT(CASE WHEN mx_insurance_type.id = 2 THEN 1 END) AS Family,
    COUNT(CASE WHEN mx_insurance_type.id = 3 THEN 1 END) AS [Groups]
FROM
    mx_insuarence_application
        JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
WHERE
     mx_insuarence_application.main_application_id IS NULL");
}

function getInsurance_status(Database $db)
{
	return $db->select("WITH MonthCTE AS (
    SELECT 1 AS MonthNumber
    UNION ALL
    SELECT MonthNumber + 1
    FROM MonthCTE
    WHERE MonthNumber < 12
),
     StatusCTE AS (
         SELECT id, txt_name, txt_color
         FROM mx_insuarance_status
     ),
     MonthStatusCTE AS (
         SELECT
             MonthCTE.MonthNumber,
             DATENAME(MONTH, DATEADD(MONTH, MonthCTE.MonthNumber - 1, '19000101')) AS MonthName,
             StatusCTE.txt_name AS StatusName,
             StatusCTE.txt_color AS Color
         FROM MonthCTE
                  CROSS JOIN StatusCTE
     ),
     ApplicationCounts AS (
         -- Counts for general statuses excluding 'Issued' and 'In Use'
         SELECT
             MONTH(mx_insuarence_application.dat_added_date) AS MonthNumber,
             mx_insuarance_status.txt_name AS StatusName,
             mx_insuarance_status.txt_color AS Color,
             COUNT(DISTINCT mx_insuarence_application.id) AS ApplicationCount
         FROM mx_insuarence_application
                  JOIN mx_insuarance_status ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
                  JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
         WHERE YEAR(mx_insuarence_application.dat_added_date) = YEAR(GETDATE())
           AND mx_insuarance_status.txt_name NOT IN ('Issued', 'In Use')
         GROUP BY
             MONTH(mx_insuarence_application.dat_added_date),
             mx_insuarance_status.txt_name,
             mx_insuarance_status.txt_color

         UNION ALL

         -- Count for 'In Use'
         SELECT
             MONTH(mx_insuarence_application.dat_added_date) AS MonthNumber,
             'In Use' AS StatusName,
             '#17becf' AS Color,
             COUNT(DISTINCT mx_insuarence_application.id) AS ApplicationCount
         FROM mx_insuarence_application
                  JOIN mx_insuarance_status ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
         WHERE mx_insuarance_status.txt_name = 'In Use'
           AND YEAR(mx_insuarence_application.dat_added_date) = YEAR(GETDATE())
         GROUP BY MONTH(mx_insuarence_application.dat_added_date)

         UNION ALL

         -- Count for 'Issued + In Use'
         SELECT
             MONTH(mx_insuarence_application.dat_added_date) AS MonthNumber,
             'Issued' AS StatusName,
             '#1f77b4' AS Color,
             COUNT(DISTINCT mx_insuarence_application.id) AS ApplicationCount
         FROM mx_insuarence_application
                  JOIN mx_insuarance_status ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
         WHERE mx_insuarance_status.txt_name IN ('Issued', 'In Use')
           AND YEAR(mx_insuarence_application.dat_added_date) = YEAR(GETDATE())
         GROUP BY MONTH(mx_insuarence_application.dat_added_date)
     )
SELECT
    MonthStatusCTE.MonthNumber,
    MonthStatusCTE.MonthName,
    MonthStatusCTE.StatusName,
    MonthStatusCTE.Color,
    ISNULL(ApplicationCounts.ApplicationCount, 0) AS ApplicationCount
FROM MonthStatusCTE
         LEFT JOIN ApplicationCounts
                   ON MonthStatusCTE.MonthNumber = ApplicationCounts.MonthNumber
                       AND MonthStatusCTE.StatusName = ApplicationCounts.StatusName
ORDER BY
    MonthStatusCTE.MonthNumber,
    MonthStatusCTE.StatusName
OPTION (MAXRECURSION 0)
");
}

function getApplicationsSummaryByMonth($db)
{
	return $db->select("WITH MonthCTE AS (
		    SELECT 1 AS MonthNumber
		    UNION ALL
		    SELECT MonthNumber + 1
		    FROM MonthCTE
		    WHERE MonthNumber < 12
		)
		SELECT
		    MonthNumber,
		    DATENAME(MONTH, DATEADD(MONTH, MonthNumber - 1, '19000101')) AS MonthName,
		    ISNULL(SUM(mx_payment.dbl_amount), 0) AS total_payments
		FROM
		    MonthCTE
		        LEFT JOIN
		    mx_payment
		    ON YEAR(mx_payment.dat_date_paid) = YEAR(GETDATE())
		        AND MONTH(mx_payment.dat_date_paid) = MonthNumber
		        AND mx_payment.opt_mx_payment_status_id = 1
		GROUP BY
		    MonthNumber,
		    DATENAME(MONTH, DATEADD(MONTH, MonthNumber - 1, '19000101'))
		ORDER BY
		    MonthNumber
		");

}
function getInsuranceApplicationSummary($db)
{
	return $db->select("
    SELECT
        mx_insuarance_status.txt_name AS status_name,
        COUNT(DISTINCT mx_insuarence_application.id) AS insurance_application,
        mx_insuarance_status.txt_color AS insurance_application_color
    FROM mx_insuarence_application
             JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
             JOIN mx_passport ON mx_insuarence_application.opt_mx_passport_id = mx_passport.id
             LEFT JOIN mx_insuarence_policy ON mx_insuarence_application.int_policy_id = mx_insuarence_policy.int_policy_id
             JOIN mx_destination ON mx_insuarence_application.opt_mx_destination_id = mx_destination.id
             JOIN mx_insuarance_application_status ON mx_insuarence_application.opt_mx_insuarance_application_status_id = mx_insuarance_application_status.id
             LEFT JOIN mx_insuarance_status ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
             JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
             JOIN mx_nationality ON mx_applicant.opt_mx_nationality_id = mx_nationality.id
             JOIN mx_state ON mx_insuarence_application.opt_mx_state_id = mx_state.id
    WHERE mx_insuarance_status.txt_name NOT IN ('Issued', 'In Use')
    GROUP BY mx_insuarance_status.txt_name, mx_insuarance_status.txt_color
    
    UNION ALL
    
    -- Individual row for 'In Use'
    SELECT
        'In Use' AS status_name,
        COUNT(DISTINCT mx_insuarence_application.id) AS insurance_application,
        '#17becf' AS insurance_application_color
    FROM mx_insuarence_application
             JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
             JOIN mx_passport ON mx_insuarence_application.opt_mx_passport_id = mx_passport.id
             LEFT JOIN mx_insuarence_policy ON mx_insuarence_application.int_policy_id = mx_insuarence_policy.int_policy_id
             JOIN mx_destination ON mx_insuarence_application.opt_mx_destination_id = mx_destination.id
             JOIN mx_insuarance_application_status ON mx_insuarence_application.opt_mx_insuarance_application_status_id = mx_insuarance_application_status.id
             LEFT JOIN mx_insuarance_status ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
             JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
             JOIN mx_nationality ON mx_applicant.opt_mx_nationality_id = mx_nationality.id
             JOIN mx_state ON mx_insuarence_application.opt_mx_state_id = mx_state.id
    WHERE mx_insuarance_status.txt_name = 'In Use'
    
    UNION ALL
    
    -- Combined row for 'Issued + In Use'
    SELECT
        'Issued' AS status_name,
        COUNT(DISTINCT mx_insuarence_application.id) AS insurance_application,
        '#1f77b4' AS insurance_application_color
    FROM mx_insuarence_application
             JOIN mx_insurance_type ON mx_insuarence_application.opt_mx_insurance_type_id = mx_insurance_type.id
             JOIN mx_passport ON mx_insuarence_application.opt_mx_passport_id = mx_passport.id
             LEFT JOIN mx_insuarence_policy ON mx_insuarence_application.int_policy_id = mx_insuarence_policy.int_policy_id
             JOIN mx_destination ON mx_insuarence_application.opt_mx_destination_id = mx_destination.id
             JOIN mx_insuarance_application_status ON mx_insuarence_application.opt_mx_insuarance_application_status_id = mx_insuarance_application_status.id
             LEFT JOIN mx_insuarance_status ON mx_insuarence_application.opt_mx_insuarance_status_id = mx_insuarance_status.id
             JOIN mx_applicant ON mx_insuarence_application.opt_mx_applicant_id = mx_applicant.id
             JOIN mx_nationality ON mx_applicant.opt_mx_nationality_id = mx_nationality.id
             JOIN mx_state ON mx_insuarence_application.opt_mx_state_id = mx_state.id
    WHERE mx_insuarance_status.txt_name IN ('Issued', 'In Use')
                                    ");
}
function getDepartedVisitorsToday(Database $db)
{
	return $db->select("SELECT
        CONVERT(DATE, l.dat_added_date) AS Date,
        ISNULL(COUNT(DISTINCT l.opt_mx_application_id), 0) AS DepartedVisitorsToday
    FROM
        mx_insuarance_application_log l
            JOIN
        mx_insuarence_application a ON l.opt_mx_application_id = a.id
    WHERE
        l.opt_mx_insuarance_status_id = 5 -- Assuming this status is for departed visitors
        AND l.dat_added_date >= CAST(GETDATE() AS DATE)
  AND l.dat_added_date  < DATEADD(DAY, 1, CAST(GETDATE() AS DATE))
    GROUP BY
        CONVERT(DATE, l.dat_added_date)
    ORDER BY
        Date;");
}

$db = new Database();

$insurance_summary = getInsuranceSummary($db);
$income_summary_by_month = getApplicationsSummaryByMonth($db);
$insurance_application_summary = getInsuranceApplicationSummary($db);
$todayPayment = getTodayPaymentSummary($db);
$getTodayDepartedVisitors = getDepartedVisitorsToday($db);
$monthlyPayment = getMonthlyPaymentSummary($db);
$allApplicationToday = getAllPaidApplicationToday($db);
$getTotalApplicationsToday = getTotalApplicationsToday($db);
$getTotalApplications = getTotalApplications($db);
$getTotalPaidApplications = getTotalPaidApplications($db);
$getExpectedVisitors = getExpectedVisitors($db);
$getExpectedVisitorsNextMonth = getExpectedVisitorsNextMonth($db);
$getArrivedVisitors = getArrivedVisitors($db);
$getDepartedVisitors = getDepartedVisitors($db);
$getInsurance_type = getInsurance_type($db);
$getTop5Applications = getTop5Applications($db);
$getApplication_Types = getApplication_Types($db);
$getInsurance_status = getInsurance_status($db);
$getIndividualApplicationDetails = getIndividualApplicationDetails($db);
$getFamilyApplicationDetails = getFamilyApplicationDetails($db);
$getGroupApplicationDetails = getGroupApplicationDetails($db);
$getTodayArrivedVisitors = getArrivedVisitorsToday($db);

$data = [
	"insurance_summary" => $insurance_summary,
	'Insurance_status' => $getInsurance_status,
	'income_summary_by_month_yearly' => $income_summary_by_month,
	"insurance_application_summary" => $insurance_application_summary,
	'payment_summary_by_today' => $todayPayment,
	'payment_summary_by_monthly' => $monthlyPayment,
	'getTodayArrivedVisitors' => $getTodayArrivedVisitors,
	'allApplicationToday' => $allApplicationToday,
	'getTotalApplicationsToday' => $getTotalApplicationsToday,
	'getTodayDepartedVisitors' => $getTodayDepartedVisitors,
	'getTotalApplications' => $getTotalApplications,
	'getTotalPaidApplications' => $getTotalPaidApplications,
	'getExpectedVisitors' => $getExpectedVisitors,
	'getExpectedVisitorsNextMonth' => $getExpectedVisitorsNextMonth,
	'getArrivedVisitors' => $getArrivedVisitors,
	'getDepartedVisitors' => $getDepartedVisitors,
	'getInsurance_type' => $getInsurance_type,
	'getTop5Applications' => $getTop5Applications,
	'getApplication_Types' => $getApplication_Types,
	'getIndividualApplicationDetails' => $getIndividualApplicationDetails,
	'getFamilyApplicationDetails' => $getFamilyApplicationDetails,
	'getGroupApplicationDetails' => $getGroupApplicationDetails,
];

echo json_encode($data, JSON_NUMERIC_CHECK);