-- 01_schema.sql (placeholder)
-- Put your CoreHR schema (CREATE TABLE statements only) here.
-- This file runs automatically when MySQL starts for the first time.

CREATE DATABASE IF NOT EXISTS corehr
  DEFAULT CHARACTER SET utf8mb4
  DEFAULT COLLATE utf8mb4_unicode_ci;

USE corehr;

-- --------------------------------------------------------

--
-- Table structure for table `account`
--

CREATE TABLE `account` (
  `id` int(2) NOT NULL,
  `ClientID` int(6) NOT NULL,
  `ContactPerson` char(75) NOT NULL,
  `BusinessName` char(100) NOT NULL,
  `BusinessNature` char(50) NOT NULL,
  `BusinessAddress` char(150) NOT NULL,
  `BusinessEmail` varchar(75) NOT NULL,
  `ContactNumbers` char(75) NOT NULL,
  `FBPage` varchar(150) NOT NULL,
  `WebSite` varchar(150) NOT NULL,
  `EmployeesNum` int(11) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants`
--

CREATE TABLE `applicants` (
  `aid` int(10) NOT NULL,
  `RequestID` int(6) NOT NULL DEFAULT 0 COMMENT 'Requisition ID',
  `PositionID` int(3) NOT NULL COMMENT 'position desired',
  `desired_salary` int(6) NOT NULL,
  `FirstName` char(30) NOT NULL,
  `MiddleName` char(30) NOT NULL,
  `LastName` char(30) NOT NULL,
  `ExtensionName` char(30) NOT NULL,
  `nick_name` char(25) DEFAULT NULL,
  `picture` varchar(40) DEFAULT NULL,
  `sex` char(1) NOT NULL,
  `bdate` date NOT NULL,
  `bplace` char(30) NOT NULL,
  `civil_stat` int(1) NOT NULL COMMENT '1 single, 2 married, 3 separated, 4 widowed',
  `religion` char(50) DEFAULT NULL,
  `height` decimal(5,2) DEFAULT NULL,
  `weight` decimal(5,2) DEFAULT NULL,
  `blood_type` varchar(5) DEFAULT NULL,
  `st_addr` varchar(50) DEFAULT NULL,
  `brgy_addr` char(50) DEFAULT NULL,
  `city_addr` char(50) DEFAULT NULL,
  `perm_addr` varchar(150) NOT NULL,
  `tel_no` varchar(15) DEFAULT NULL,
  `cp_no` varchar(15) DEFAULT NULL,
  `email` varchar(40) DEFAULT NULL,
  `tin` varchar(15) DEFAULT NULL,
  `gsis_id` varchar(15) DEFAULT NULL,
  `sss_id` varchar(15) DEFAULT NULL,
  `philhealth` varchar(15) DEFAULT NULL,
  `pagibig` varchar(15) DEFAULT NULL,
  `prc_num` char(20) DEFAULT NULL,
  `cse_num` char(20) DEFAULT NULL,
  `qualification` int(1) DEFAULT NULL COMMENT '0 if unqualified, 1 if qualified, 2 if highly-qualified',
  `EmployeeID` int(6) NOT NULL DEFAULT 0 COMMENT 'non-zero if applicant is an employee already'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_attachments`
--

CREATE TABLE `applicants_attachments` (
  `aid` int(10) NOT NULL,
  `appID` int(10) NOT NULL COMMENT 'applicant id',
  `efile` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_dependents`
--

CREATE TABLE `applicants_dependents` (
  `did` int(6) NOT NULL,
  `aid` int(4) NOT NULL,
  `lname` char(25) NOT NULL,
  `fname` char(25) NOT NULL,
  `mname` char(25) NOT NULL,
  `sex` char(1) NOT NULL COMMENT 'M or F',
  `relation` char(15) NOT NULL,
  `bdate` date NOT NULL,
  `occupation` char(35) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_eligibilities`
--

CREATE TABLE `applicants_eligibilities` (
  `eeid` int(6) NOT NULL,
  `aid` int(10) NOT NULL,
  `ename` varchar(40) NOT NULL COMMENT 'eligibility',
  `rating` decimal(6,2) NOT NULL,
  `edate` date NOT NULL COMMENT 'date of examination',
  `eplace` varchar(150) NOT NULL COMMENT 'place of examination',
  `license_num` varchar(25) NOT NULL,
  `license_exp` date NOT NULL COMMENT 'date of validity'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_experiences`
--

CREATE TABLE `applicants_experiences` (
  `aeid` int(10) NOT NULL,
  `aid` int(10) NOT NULL,
  `company` char(50) NOT NULL,
  `address` char(75) NOT NULL,
  `estart` date NOT NULL COMMENT 'start date of work',
  `eend` date NOT NULL COMMENT 'end date of work',
  `position` varchar(30) NOT NULL,
  `salary` decimal(8,2) NOT NULL,
  `reason` char(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_families`
--

CREATE TABLE `applicants_families` (
  `fid` int(4) NOT NULL,
  `aid` int(4) NOT NULL,
  `s_lname` char(25) DEFAULT NULL,
  `s_mname` char(25) DEFAULT NULL,
  `s_fname` char(25) DEFAULT NULL,
  `s_ename` char(10) DEFAULT NULL,
  `s_bdate` date DEFAULT NULL,
  `s_bplace` char(50) DEFAULT NULL,
  `s_education` char(50) DEFAULT NULL,
  `children` int(2) DEFAULT NULL COMMENT 'number of children',
  `s_occupation` varchar(30) DEFAULT NULL,
  `s_employer` varchar(50) DEFAULT NULL,
  `s_employer_addr` varchar(100) DEFAULT NULL,
  `s_employer_num` varchar(30) DEFAULT NULL,
  `f_lname` char(25) DEFAULT NULL,
  `f_fname` char(25) DEFAULT NULL,
  `f_mname` char(25) DEFAULT NULL,
  `f_ename` char(10) DEFAULT NULL,
  `f_bdate` date DEFAULT NULL,
  `f_occupation` char(50) DEFAULT NULL,
  `m_lname` char(25) DEFAULT NULL,
  `m_fname` char(25) DEFAULT NULL,
  `m_mname` char(25) NOT NULL,
  `m_ename` char(10) DEFAULT NULL,
  `m_bdate` date DEFAULT NULL,
  `m_occupation` char(50) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_references`
--

CREATE TABLE `applicants_references` (
  `rid` int(8) NOT NULL,
  `aid` int(8) NOT NULL,
  `rname` char(50) NOT NULL,
  `company` varchar(100) NOT NULL,
  `position` char(50) NOT NULL,
  `tel_no` varchar(20) NOT NULL,
  `relationship` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_schools`
--

CREATE TABLE `applicants_schools` (
  `sid` int(6) NOT NULL,
  `aid` int(4) NOT NULL COMMENT 'employee id',
  `slevel` int(1) NOT NULL COMMENT '1 elem, 2 secondary, 3 vocational, 4 college, 5 masters, 6 phd',
  `school` varchar(75) NOT NULL COMMENT 'name of school',
  `degree` varchar(50) DEFAULT NULL COMMENT 'degree or course',
  `grad_yr` int(4) DEFAULT NULL COMMENT 'year graduated'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applicants_trainings`
--

CREATE TABLE `applicants_trainings` (
  `tid` int(6) NOT NULL,
  `aid` int(10) NOT NULL,
  `tname` varchar(150) NOT NULL,
  `tstart` date NOT NULL,
  `tend` date NOT NULL,
  `nhours` int(3) NOT NULL,
  `ttype` varchar(25) NOT NULL COMMENT 'type of learning - managerial, supervisory, technical',
  `sponsor` varchar(30) NOT NULL COMMENT 'conducted by / sponsor'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applications`
--

CREATE TABLE `applications` (
  `aid` int(10) NOT NULL,
  `RequestID` int(10) NOT NULL COMMENT 'requisition id',
  `aaid` int(10) NOT NULL COMMENT 'applicant id',
  `adtime` datetime NOT NULL COMMENT 'datetime submitted',
  `endorsed_dtime` datetime DEFAULT NULL,
  `endorsed_remarks` char(100) DEFAULT NULL,
  `exam_sched` datetime DEFAULT NULL COMMENT 'scheduled date/time of exam',
  `exam_dtime` datetime DEFAULT NULL COMMENT 'actual date/time of exam',
  `exam_pass` int(1) DEFAULT NULL,
  `exam_results` char(100) DEFAULT NULL,
  `interview_sched` datetime DEFAULT NULL COMMENT 'scheduled date/time of interview',
  `interview_dtime` datetime DEFAULT NULL COMMENT 'actual date/time of interview',
  `interview_pass` int(1) DEFAULT NULL,
  `interview_results` char(100) DEFAULT NULL,
  `status` int(1) NOT NULL DEFAULT 0 COMMENT '1 if accepted, 0 if pending, -1 if rejected',
  `last_update_by` int(6) NOT NULL DEFAULT 0,
  `date_last_updated` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `applications_efiles`
--

CREATE TABLE `applications_efiles` (
  `aeid` int(10) NOT NULL,
  `aid` int(10) NOT NULL,
  `afile` varchar(50) NOT NULL,
  `user_id` int(4) NOT NULL,
  `user_dtime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `assets`
--

CREATE TABLE `assets` (
  `aid` int(6) NOT NULL,
  `DepartmentID` int(2) NOT NULL,
  `cid` int(2) NOT NULL,
  `adesc` char(75) NOT NULL,
  `anum` char(20) NOT NULL,
  `brand_name` char(10) NOT NULL,
  `model_name` varchar(25) NOT NULL,
  `serial` varchar(25) NOT NULL,
  `acquired_date` date NOT NULL,
  `acquired_value` decimal(10,2) NOT NULL,
  `depreciated_date` date DEFAULT NULL,
  `depreciated_value` decimal(10,2) NOT NULL,
  `current_value` decimal(10,2) NOT NULL,
  `EmployeeID` int(3) NOT NULL,
  `remarks` varchar(255) NOT NULL,
  `UserID` int(3) NOT NULL,
  `UserDTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attachments_files`
--

CREATE TABLE `attachments_files` (
  `eaid` int(10) NOT NULL,
  `aid` int(10) NOT NULL,
  `efile` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='employees-attachments files';

-- --------------------------------------------------------

--
-- Table structure for table `attachment_types`
--

CREATE TABLE `attachment_types` (
  `tid` int(2) NOT NULL,
  `tname` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance`
--

CREATE TABLE `attendance` (
  `aid` int(10) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `adate` date DEFAULT NULL,
  `in1` time DEFAULT NULL,
  `out1` time DEFAULT NULL,
  `in2` time NOT NULL,
  `out2` time NOT NULL,
  `wdid` int(2) NOT NULL COMMENT 'work days id',
  `status` tinyint(1) NOT NULL COMMENT '1 present, \r\n2 Half-Day \r\n3 unpaid leave, \r\n4 vacation leave, \r\n5 sick leave, \r\n6 service incentive leave, \r\n7 maternity leave, \r\n8 paternity leave, \r\n9 parental leave',
  `credit` decimal(4,2) NOT NULL,
  `multiplier` decimal(5,3) NOT NULL,
  `tardiness` int(4) DEFAULT NULL,
  `undertime` int(4) DEFAULT NULL,
  `NightDiff` decimal(4,2) DEFAULT NULL,
  `remarks` varchar(150) DEFAULT NULL,
  `pay` decimal(6,2) NOT NULL DEFAULT 0.00,
  `deduction` decimal(5,2) NOT NULL DEFAULT 0.00,
  `UserID` int(4) DEFAULT NULL,
  `UserDTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `attendance2`
--

CREATE TABLE `attendance2` (
  `aid` int(11) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `amonth` int(2) NOT NULL,
  `ayear` int(4) NOT NULL,
  `1` decimal(3,1) NOT NULL,
  `2` decimal(3,1) NOT NULL,
  `3` decimal(3,1) NOT NULL,
  `4` decimal(3,1) NOT NULL,
  `5` decimal(3,1) NOT NULL,
  `6` decimal(3,1) NOT NULL,
  `7` decimal(3,1) NOT NULL,
  `8` decimal(3,1) NOT NULL,
  `9` decimal(3,1) NOT NULL,
  `10` decimal(3,1) NOT NULL,
  `11` decimal(3,1) NOT NULL,
  `12` decimal(3,1) NOT NULL,
  `13` decimal(3,1) NOT NULL,
  `14` decimal(3,1) NOT NULL,
  `15` decimal(3,1) NOT NULL,
  `16` decimal(3,1) NOT NULL,
  `17` decimal(3,1) NOT NULL,
  `18` decimal(3,1) NOT NULL,
  `19` decimal(3,1) NOT NULL,
  `20` decimal(3,1) NOT NULL,
  `21` decimal(3,1) NOT NULL,
  `22` decimal(3,1) NOT NULL,
  `23` decimal(3,1) NOT NULL,
  `24` decimal(3,1) NOT NULL,
  `25` decimal(3,1) NOT NULL,
  `26` decimal(3,1) NOT NULL,
  `27` decimal(3,1) NOT NULL,
  `28` decimal(3,1) NOT NULL,
  `29` decimal(3,1) NOT NULL,
  `30` decimal(3,1) NOT NULL,
  `31` decimal(3,1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `benefits`
--

CREATE TABLE `benefits` (
  `bid` int(11) NOT NULL,
  `btype` int(11) NOT NULL COMMENT '1 regular, 2 deminimis',
  `benefit` char(255) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `categories`
--

CREATE TABLE `categories` (
  `cid` int(2) NOT NULL,
  `cname` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `companies`
--

CREATE TABLE `companies` (
  `CompanyID` int(3) NOT NULL,
  `CompanyName` char(100) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `config`
--

CREATE TABLE `config` (
  `cid` int(3) NOT NULL,
  `config_name` char(50) NOT NULL,
  `config_value` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `departments`
--

CREATE TABLE `departments` (
  `DepartmentID` int(4) NOT NULL,
  `DepartmentName` char(50) NOT NULL,
  `DepartmentCode` char(6) NOT NULL,
  `DepartmentHead` int(4) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `disbursements_details`
--

CREATE TABLE `disbursements_details` (
  `ddid` int(10) NOT NULL,
  `did` int(10) NOT NULL,
  `ref_num` varchar(15) NOT NULL,
  `supplier` char(75) NOT NULL,
  `dtid` int(3) NOT NULL,
  `ddesc` char(150) NOT NULL,
  `amount` decimal(8,2) UNSIGNED NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci COMMENT='disbursements';

-- --------------------------------------------------------

--
-- Table structure for table `disbursement_types`
--

CREATE TABLE `disbursement_types` (
  `dtid` int(3) NOT NULL,
  `dname` char(50) CHARACTER SET latin1 COLLATE latin1_general_ci NOT NULL,
  `ewt` decimal(4,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees`
--

CREATE TABLE `employees` (
  `EmployeeID` int(6) NOT NULL,
  `EmployeeCode` varchar(20) NOT NULL COMMENT 'employee number given by otc',
  `EmployeeTypeID` tinyint(1) NOT NULL COMMENT 'eid in employees_types',
  `FirstName` char(25) NOT NULL,
  `MiddleName` char(25) NOT NULL,
  `LastName` char(25) NOT NULL,
  `ExtensionName` char(10) NOT NULL,
  `DepartmentID` int(2) NOT NULL,
  `PositionID` int(3) NOT NULL COMMENT 'position ID',
  `DailyRate` decimal(7,2) NOT NULL COMMENT 'daily rate',
  `MonthlyRate` decimal(8,2) NOT NULL COMMENT 'monthly salary',
  `PayPeriod` int(1) NOT NULL,
  `TimeBased` int(1) NOT NULL COMMENT '1 if time-based, 0 if output-based',
  `wdtype` int(1) NOT NULL COMMENT 'tbl working_days',
  `WorkSchedID` int(3) NOT NULL COMMENT 'work sched ID',
  `SSSPremium` int(1) NOT NULL,
  `HDMFPremium` int(1) NOT NULL,
  `PHICPremium` int(1) NOT NULL,
  `BIRTax` int(1) NOT NULL,
  `OJTDate` date DEFAULT NULL,
  `HireDate` date NOT NULL,
  `ExpireDate` date DEFAULT NULL,
  `Picture` varchar(40) DEFAULT NULL,
  `completion` int(11) NOT NULL,
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_attachments`
--

CREATE TABLE `employees_attachments` (
  `aid` int(10) NOT NULL,
  `EmployeeID` int(10) NOT NULL,
  `ddate` date NOT NULL COMMENT 'date of document',
  `tid` int(2) NOT NULL COMMENT 'type of attachment',
  `atitle` char(100) NOT NULL COMMENT 'title of attachment',
  `adesc` char(100) NOT NULL COMMENT 'description of attachment',
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_banks`
--

CREATE TABLE `employees_banks` (
  `BankID` int(6) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `BankName` char(50) NOT NULL,
  `Branch` char(100) NOT NULL,
  `AccountNo` char(20) NOT NULL,
  `AccountName` char(50) NOT NULL,
  `SwiftCode` char(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_benefits`
--

CREATE TABLE `employees_benefits` (
  `eaid` int(6) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `bid` int(3) NOT NULL,
  `ebenefit` decimal(7,2) NOT NULL,
  `given_full` int(1) NOT NULL COMMENT '1 if yes, 0 if attendance-based',
  `bstart` date NOT NULL COMMENT 'start date of benefit',
  `bend` date NOT NULL COMMENT 'end date of benefit',
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_children`
--

CREATE TABLE `employees_children` (
  `cid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `cname` char(50) NOT NULL,
  `bdate` date NOT NULL,
  `bplace` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_credits`
--

CREATE TABLE `employees_credits` (
  `cid` int(10) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `lid` int(2) NOT NULL,
  `lstart` date DEFAULT NULL,
  `lend` date DEFAULT NULL,
  `credits` decimal(4,2) NOT NULL,
  `balance` decimal(4,2) NOT NULL,
  `UserID` int(3) NOT NULL,
  `UserDTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_dependents`
--

CREATE TABLE `employees_dependents` (
  `did` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `dname` char(50) NOT NULL,
  `relationship` char(15) NOT NULL,
  `bdate` date NOT NULL,
  `bplace` char(75) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_disbursements`
--

CREATE TABLE `employees_disbursements` (
  `did` int(10) NOT NULL,
  `dnum` char(15) NOT NULL,
  `ddate` date NOT NULL COMMENT 'date of disbursement',
  `EmployeeID` int(6) NOT NULL COMMENT 'employee id',
  `total` decimal(10,2) NOT NULL,
  `UserID` int(3) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_disciplinaries`
--

CREATE TABLE `employees_disciplinaries` (
  `did` int(6) NOT NULL,
  `ddate` date NOT NULL COMMENT 'date of warning',
  `EmployeeID` int(6) NOT NULL COMMENT 'employee id',
  `vid` int(2) NOT NULL COMMENT 'violation type id',
  `v_others` char(75) NOT NULL COMMENT 'other type of violation',
  `vdtime` datetime NOT NULL COMMENT 'date/time of violation',
  `vplace` char(50) NOT NULL COMMENT 'place of violation',
  `stmt_er` char(255) NOT NULL COMMENT 'statement of employer',
  `stmt_ee` char(255) NOT NULL COMMENT 'statement of employee',
  `decision` char(255) NOT NULL COMMENT 'warning decision',
  `UserID` int(2) NOT NULL COMMENT 'prepared by',
  `UserDTime` datetime NOT NULL COMMENT 'date/time prepared',
  `ee_signed` date NOT NULL COMMENT 'employee date signed',
  `sup_signed` date NOT NULL COMMENT 'supervisor date signed'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_eligibilities`
--

CREATE TABLE `employees_eligibilities` (
  `eeid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `ename` varchar(40) NOT NULL COMMENT 'eligibility',
  `rating` decimal(6,2) NOT NULL,
  `edate` date NOT NULL COMMENT 'date of examination',
  `eplace` varchar(150) NOT NULL COMMENT 'place of examination',
  `license_num` varchar(25) NOT NULL,
  `license_exp` date NOT NULL COMMENT 'date of validity'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_emergency`
--

CREATE TABLE `employees_emergency` (
  `cid` int(8) NOT NULL,
  `EmployeeID` int(8) NOT NULL,
  `cname` char(50) NOT NULL,
  `relationship` char(15) NOT NULL,
  `address` varchar(150) NOT NULL,
  `tel_no` varchar(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_experiences`
--

CREATE TABLE `employees_experiences` (
  `eeid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `estart` date NOT NULL COMMENT 'start date of work',
  `eend` date NOT NULL COMMENT 'end date of work',
  `position` varchar(30) NOT NULL,
  `company` varchar(75) NOT NULL,
  `salary` decimal(8,2) NOT NULL,
  `sgrade` int(2) NOT NULL COMMENT 'salary grade',
  `sstep` varchar(4) NOT NULL COMMENT 'salary step "00-0"',
  `status` char(15) NOT NULL,
  `govt` int(1) NOT NULL COMMENT '1 if yes, 0 if no'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_families`
--

CREATE TABLE `employees_families` (
  `fid` int(4) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `s_lname` char(25) NOT NULL,
  `s_mname` char(25) NOT NULL,
  `s_fname` char(25) NOT NULL,
  `s_ename` char(10) NOT NULL,
  `s_bdate` date NOT NULL,
  `s_bplace` char(20) NOT NULL,
  `s_occupation` varchar(30) NOT NULL,
  `s_employer` varchar(50) NOT NULL,
  `s_employer_addr` varchar(100) NOT NULL,
  `s_employer_num` varchar(30) NOT NULL,
  `f_lname` char(25) NOT NULL,
  `f_fname` char(25) NOT NULL,
  `f_mname` char(25) NOT NULL,
  `f_ename` char(10) NOT NULL,
  `m_lname` char(25) NOT NULL,
  `m_fname` char(25) NOT NULL,
  `m_mname` char(25) NOT NULL,
  `m_ename` char(10) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_hirings`
--

CREATE TABLE `employees_hirings` (
  `hid` int(6) NOT NULL,
  `ContractNum` char(25) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `DepartmentID` int(3) NOT NULL,
  `PositionID` int(3) NOT NULL,
  `DailyRate` decimal(7,2) NOT NULL,
  `MonthlyRate` decimal(8,2) NOT NULL,
  `PayPeriod` int(1) NOT NULL,
  `EmployeeTypeID` int(1) NOT NULL,
  `StartDate` date NOT NULL COMMENT 'start date of hiring',
  `EndDate` date NOT NULL COMMENT 'end date of hiring',
  `Active` int(1) NOT NULL,
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_histories`
--

CREATE TABLE `employees_histories` (
  `hid` int(10) NOT NULL,
  `htype` int(2) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `details1` char(100) NOT NULL,
  `details2` char(100) NOT NULL,
  `UserID` int(3) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_histories2`
--

CREATE TABLE `employees_histories2` (
  `ehid` int(10) NOT NULL,
  `EmployeeID` int(6) NOT NULL COMMENT 'employee ID',
  `chrono` char(10) NOT NULL COMMENT 'chrono number',
  `hire_date` date DEFAULT NULL,
  `anniv_date` date DEFAULT NULL COMMENT 'anniversary date',
  `ojt_date` date DEFAULT NULL COMMENT 'OJT date',
  `prob_date` date DEFAULT NULL COMMENT 'probation date',
  `regular_date` date DEFAULT NULL COMMENT 'regular date',
  `resign_date` date DEFAULT NULL COMMENT 'resign date',
  `rehire_date` date DEFAULT NULL COMMENT 'rehired date',
  `retire_date` date DEFAULT NULL COMMENT 'retire date',
  `termination_date` date DEFAULT NULL COMMENT 'termination date',
  `redundancy_date` date DEFAULT NULL COMMENT 'redundancy date'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_info`
--

CREATE TABLE `employees_info` (
  `iid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `itype` int(1) NOT NULL COMMENT '1 skills hobbies, 2 non-acad destinctions, 3 organizations',
  `iinfo` varchar(50) NOT NULL COMMENT 'information'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_leaves`
--

CREATE TABLE `employees_leaves` (
  `elid` int(10) NOT NULL,
  `elnum` char(15) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `lid` int(2) NOT NULL COMMENT 'leave type',
  `ldate` date NOT NULL,
  `credit` int(1) NOT NULL DEFAULT 1 COMMENT '1 full day, 2 half-day AM, 3 half-day PM',
  `stats` int(1) NOT NULL COMMENT '-1 disapproved, 0 pending, 1 approved',
  `remarks` char(50) NOT NULL,
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL,
  `ApproveID` int(6) NOT NULL,
  `ApproveDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_loans`
--

CREATE TABLE `employees_loans` (
  `lid` int(6) NOT NULL,
  `lnum` char(30) NOT NULL COMMENT 'reference / control number',
  `EmployeeID` int(6) NOT NULL,
  `ldate` date NOT NULL,
  `agency` tinyint(1) NOT NULL COMMENT '1 sss, 2 hdmf, 3 company, 4 cash bond',
  `ldesc` char(100) NOT NULL COMMENT 'description name of loan, etc',
  `amount` decimal(7,2) NOT NULL,
  `nmonths` int(3) NOT NULL,
  `interest` int(3) NOT NULL DEFAULT 0,
  `amortization` decimal(8,2) NOT NULL,
  `start_date` date NOT NULL,
  `end_date` date NOT NULL,
  `balance` decimal(8,2) NOT NULL,
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_overtime`
--

CREATE TABLE `employees_overtime` (
  `eoid` int(6) NOT NULL,
  `onum` char(15) NOT NULL COMMENT 'reference / control number',
  `EmployeeID` int(6) NOT NULL,
  `odate` date NOT NULL,
  `hours` decimal(4,2) NOT NULL,
  `hourly_rate` decimal(6,2) NOT NULL,
  `wdid` int(2) NOT NULL,
  `wsid` int(2) NOT NULL,
  `multiplier` decimal(5,3) NOT NULL,
  `ot_value` decimal(7,2) NOT NULL,
  `remarks` char(100) NOT NULL,
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_payments`
--

CREATE TABLE `employees_payments` (
  `lpid` int(10) NOT NULL,
  `lid` int(6) NOT NULL COMMENT 'loan id',
  `did` int(10) NOT NULL COMMENT 'payroll detail id',
  `EmployeeID` int(6) NOT NULL,
  `ldate` date NOT NULL COMMENT 'date of payment',
  `amount` decimal(8,2) NOT NULL,
  `UserID` int(3) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_payrolls`
--

CREATE TABLE `employees_payrolls` (
  `pid` int(10) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `tax_code` char(10) NOT NULL,
  `tax` decimal(8,2) NOT NULL,
  `sss_ee` decimal(8,2) NOT NULL,
  `sss_er` decimal(8,2) NOT NULL,
  `phic_ee` decimal(8,2) NOT NULL,
  `phic_er` decimal(8,2) NOT NULL,
  `hdmf_ee` decimal(8,2) NOT NULL,
  `hdmf_er` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='payroll details';

-- --------------------------------------------------------

--
-- Table structure for table `employees_pds`
--

CREATE TABLE `employees_pds` (
  `pid` int(10) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `sex` char(1) NOT NULL,
  `bdate` date NOT NULL,
  `bplace` char(30) NOT NULL,
  `civil_stat` int(1) NOT NULL COMMENT '1 single, 2 married, 3 separated, 4 widowed',
  `citizenship` char(25) NOT NULL COMMENT '1 filipino, 2 dual',
  `height` decimal(5,2) NOT NULL,
  `weight` decimal(5,2) NOT NULL,
  `blood_type` char(5) NOT NULL,
  `st_addr` char(50) NOT NULL,
  `brgy_addr` char(50) NOT NULL,
  `city_addr` char(50) NOT NULL,
  `perm_addr` char(150) NOT NULL,
  `tel_no` varchar(15) NOT NULL,
  `cp_no` varchar(15) NOT NULL,
  `email` varchar(50) NOT NULL,
  `tin` char(15) NOT NULL,
  `gsis_id` char(15) NOT NULL,
  `sss_id` char(15) NOT NULL,
  `philhealth` char(15) NOT NULL,
  `pagibig` char(15) NOT NULL,
  `prc_num` char(20) NOT NULL,
  `cse_num` char(20) NOT NULL,
  `crn` char(12) NOT NULL COMMENT 'common reference number',
  `facebook` varchar(100) DEFAULT NULL,
  `linkedin` varchar(100) DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_promotions`
--

CREATE TABLE `employees_promotions` (
  `epid` int(6) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `PositionID` int(2) NOT NULL,
  `salary` decimal(9,2) NOT NULL,
  `benefits` decimal(8,2) NOT NULL,
  `EmployeeTypeID` int(1) NOT NULL,
  `adate` date NOT NULL COMMENT 'appointment date',
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_ratings`
--

CREATE TABLE `employees_ratings` (
  `rid` int(6) NOT NULL,
  `ryear` int(4) NOT NULL,
  `sem` int(1) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `pid` int(2) NOT NULL,
  `rating` decimal(4,2) NOT NULL,
  `user_id` int(4) NOT NULL,
  `user_dtime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_restdays`
--

CREATE TABLE `employees_restdays` (
  `rdid` int(6) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `ryear` int(4) NOT NULL COMMENT 'year',
  `rmonth` int(2) NOT NULL COMMENT 'month',
  `rday` int(1) NOT NULL COMMENT 'DAYOFWEEK() - 1 sunday, 7 saturday',
  `remarks` char(100) NOT NULL,
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_schools`
--

CREATE TABLE `employees_schools` (
  `sid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL COMMENT 'employee id',
  `slevel` int(1) NOT NULL COMMENT '1 elem, 2 secondary, 3 vocational, 4 college, 5 masters, 6 phd',
  `school` varchar(75) NOT NULL COMMENT 'name of school',
  `degree` varchar(50) NOT NULL COMMENT 'degree or course',
  `sstart` int(4) NOT NULL COMMENT 'start date of school',
  `send` int(4) NOT NULL COMMENT 'end date of school',
  `level_earned` int(3) NOT NULL COMMENT 'highes level or units earned if not graudated',
  `grad_yr` int(4) NOT NULL COMMENT 'year graduated',
  `honors` varchar(50) NOT NULL COMMENT 'scholarship / honors received'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_separations`
--

CREATE TABLE `employees_separations` (
  `sid` int(6) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `PositionID` int(3) NOT NULL,
  `salary` decimal(9,2) NOT NULL,
  `benefits` decimal(8,2) NOT NULL,
  `sdate` date NOT NULL COMMENT 'separation date',
  `mode` int(1) NOT NULL,
  `UserID` int(6) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_trainings`
--

CREATE TABLE `employees_trainings` (
  `tid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `tname` varchar(150) NOT NULL,
  `tstart` date NOT NULL,
  `tend` date NOT NULL,
  `nhours` int(3) NOT NULL,
  `ttype` varchar(25) NOT NULL COMMENT 'type of learning - managerial, supervisory, technical',
  `sponsor` varchar(30) NOT NULL COMMENT 'conducted by / sponsor'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_types`
--

CREATE TABLE `employees_types` (
  `EmployeeTypeID` int(2) NOT NULL,
  `EmployeeTypeName` char(30) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `employees_voluntaries`
--

CREATE TABLE `employees_voluntaries` (
  `wid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `wname` varchar(50) NOT NULL COMMENT 'voluntary work name',
  `waddr` varchar(100) NOT NULL,
  `wstart` date NOT NULL COMMENT 'start of voluntary work',
  `wend` date NOT NULL COMMENT 'end of voluntary work',
  `nhours` decimal(5,2) NOT NULL COMMENT 'number of hours',
  `job_desc` varchar(75) NOT NULL COMMENT 'position / nature of work'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci COMMENT='employees'' voluntary works';

-- --------------------------------------------------------

--
-- Table structure for table `leave_applications`
--

CREATE TABLE `leave_applications` (
  `aid` int(10) NOT NULL,
  `anum` char(15) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `lid` int(2) NOT NULL COMMENT 'leave type',
  `fr_date` date NOT NULL,
  `to_date` date NOT NULL,
  `lnum` int(3) NOT NULL COMMENT 'number of days',
  `stats` int(1) NOT NULL COMMENT '-1 disapproved, 0 pending, 1 approved',
  `remarks` char(50) NOT NULL,
  `user_id` int(6) NOT NULL,
  `user_dtime` datetime NOT NULL,
  `approve_id` int(6) NOT NULL,
  `approve_dtime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_credits`
--

CREATE TABLE `leave_credits` (
  `lcid` int(4) NOT NULL,
  `lcyear` int(4) NOT NULL,
  `vacation` int(2) NOT NULL,
  `sick` int(2) NOT NULL,
  `incentive` int(2) NOT NULL,
  `maternity` int(2) NOT NULL,
  `paternity` int(2) NOT NULL,
  `parental` int(2) NOT NULL,
  `unpaid` int(2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `leave_types`
--

CREATE TABLE `leave_types` (
  `lid` int(2) NOT NULL,
  `lname` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `logs`
--

CREATE TABLE `logs` (
  `LogID` bigint(20) NOT NULL,
  `LogDtime` datetime NOT NULL,
  `LogType` tinyint(1) NOT NULL COMMENT '1 add, 2 edit, 3 delete, 4 verify/confirm, 5 view, 6 print, 0 log in/out',
  `UserID` int(4) NOT NULL,
  `TableName` varchar(50) NOT NULL,
  `PKID` int(6) NOT NULL COMMENT 'pk id of accessed data'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outputs`
--

CREATE TABLE `outputs` (
  `oid` int(6) NOT NULL,
  `CycleID` int(6) NOT NULL,
  `EmployeeID` int(11) NOT NULL,
  `target_points` int(3) NOT NULL,
  `actual_points` int(3) NOT NULL,
  `UserID` int(4) NOT NULL,
  `UserDTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `outputs_details`
--

CREATE TABLE `outputs_details` (
  `odid` int(8) NOT NULL,
  `oid` int(6) NOT NULL,
  `target_objective` char(255) NOT NULL,
  `target_points` int(3) NOT NULL,
  `actual_output` char(255) NOT NULL,
  `actual_points` int(3) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payrolls`
--

CREATE TABLE `payrolls` (
  `pid` int(10) NOT NULL,
  `PayPeriod` int(1) NOT NULL COMMENT '1 Monthly, 2 Bi-Monthly, 3 Weekly, 4 Daily, 0 Special',
  `PYear` int(4) DEFAULT NULL,
  `PMonth` int(2) NOT NULL,
  `CycleID` int(4) NOT NULL COMMENT 'payroll cycles',
  `PayDate` date DEFAULT NULL,
  `CycleStart` date DEFAULT NULL,
  `CycleEnd` date DEFAULT NULL,
  `total_basic` decimal(15,2) NOT NULL,
  `total_gross` decimal(12,2) NOT NULL,
  `benefits` decimal(10,2) NOT NULL,
  `sss_ee` decimal(9,2) NOT NULL,
  `sss_er` decimal(9,2) NOT NULL,
  `hdmf_ee` decimal(9,2) NOT NULL,
  `hdmf_er` decimal(9,2) NOT NULL,
  `phic_ee` decimal(9,2) NOT NULL,
  `phic_er` decimal(9,2) NOT NULL,
  `sss_loans` decimal(10,2) NOT NULL,
  `hdmf_loans` decimal(10,2) NOT NULL,
  `loans` decimal(10,2) NOT NULL,
  `wtax` decimal(8,2) NOT NULL,
  `payable` decimal(15,2) NOT NULL,
  `UserID` int(6) DEFAULT NULL,
  `UserDTime` datetime DEFAULT NULL,
  `User2ID` int(6) DEFAULT 0,
  `User2DTime` datetime DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payrolls_adjustments`
--

CREATE TABLE `payrolls_adjustments` (
  `PAID` int(11) NOT NULL,
  `CycleID` int(11) NOT NULL,
  `EmployeeID` int(11) NOT NULL,
  `adjustment` decimal(7,2) NOT NULL,
  `cash_bond` decimal(7,2) NOT NULL,
  `mp2` decimal(6,2) NOT NULL DEFAULT 0.00 COMMENT 'hdmf mp2 savings',
  `remarks` char(255) NOT NULL,
  `UserID` int(11) NOT NULL,
  `UserDTime` datetime NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payrolls_benefits`
--

CREATE TABLE `payrolls_benefits` (
  `PBID` int(8) NOT NULL,
  `pid` int(6) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `bid` int(3) NOT NULL,
  `benefit` decimal(7,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payrolls_cycles`
--

CREATE TABLE `payrolls_cycles` (
  `CycleID` int(8) NOT NULL,
  `PayPeriod` int(1) NOT NULL COMMENT '1 monthly, 2 bi-monthly, 3 weekly, 4 daily',
  `CycleStart` date NOT NULL,
  `CycleEnd` date NOT NULL,
  `WorkDaysNum` int(2) NOT NULL COMMENT 'number of working days',
  `CycleMonth` int(2) NOT NULL COMMENT 'month number',
  `CycleYear` int(4) NOT NULL COMMENT 'year',
  `PayDate` date DEFAULT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payrolls_details`
--

CREATE TABLE `payrolls_details` (
  `did` int(10) NOT NULL,
  `pid` int(10) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `daily` decimal(7,2) NOT NULL,
  `monthly` decimal(8,2) NOT NULL,
  `wdays` decimal(4,2) NOT NULL COMMENT 'worked days',
  `nw_holidays` decimal(4,2) NOT NULL COMMENT 'no work holidays',
  `whdays` decimal(4,2) NOT NULL COMMENT 'worked holidays',
  `leaves` decimal(4,2) NOT NULL COMMENT 'number of approved leaves',
  `overtime` decimal(4,2) NOT NULL COMMENT 'overtime in hrs',
  `tut_min` int(5) NOT NULL COMMENT 'tardiness / UT in minutes',
  `tut_value` decimal(8,2) NOT NULL COMMENT 'tardiness / UT in peso',
  `basic` decimal(8,2) NOT NULL,
  `ot_value` decimal(8,2) NOT NULL COMMENT 'OT in peso',
  `NightDiff` decimal(8,2) NOT NULL,
  `benefits` decimal(8,2) NOT NULL COMMENT 'benefits and allowances',
  `adjustments` decimal(7,2) NOT NULL DEFAULT 0.00 COMMENT 'salary adjustments',
  `gross` decimal(8,2) NOT NULL,
  `claims` decimal(8,2) NOT NULL COMMENT 'reimbursements',
  `sss_ee` decimal(6,2) NOT NULL,
  `sss_er` decimal(6,2) NOT NULL,
  `sss_pee` decimal(6,2) NOT NULL,
  `sss_per` decimal(6,2) NOT NULL,
  `hdmf_ee` decimal(6,2) NOT NULL,
  `hdmf_er` decimal(6,2) NOT NULL,
  `phic_ee` decimal(6,2) NOT NULL,
  `phic_er` decimal(6,2) NOT NULL,
  `cash_bond` decimal(6,2) NOT NULL DEFAULT 0.00,
  `mp2` decimal(6,2) NOT NULL DEFAULT 0.00,
  `sss_loans` decimal(6,2) NOT NULL,
  `hdmf_loans` decimal(6,2) NOT NULL,
  `loans` decimal(8,2) NOT NULL COMMENT 'company loans',
  `cb_loans` decimal(7,2) NOT NULL DEFAULT 0.00 COMMENT 'cash bond loans',
  `wtax` decimal(7,2) NOT NULL,
  `deductions` decimal(6,2) NOT NULL,
  `payable` decimal(8,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payrolls_loans`
--

CREATE TABLE `payrolls_loans` (
  `PLID` int(8) NOT NULL,
  `pid` int(6) NOT NULL,
  `EmployeeID` int(4) NOT NULL,
  `agency` int(1) NOT NULL,
  `ldesc` char(100) NOT NULL,
  `amount` decimal(7,2) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `payrolls_summary`
--

CREATE TABLE `payrolls_summary` (
  `sid` int(10) NOT NULL,
  `CycleID` int(10) NOT NULL,
  `EmployeeID` int(6) NOT NULL,
  `month_rate` decimal(8,2) NOT NULL DEFAULT 0.00,
  `day_rate` decimal(7,2) NOT NULL DEFAULT 0.00 COMMENT 'day rate',
  `hr_rate` decimal(6,2) NOT NULL DEFAULT 0.00 COMMENT 'hour rate',
  `min_rate` decimal(6,3) NOT NULL DEFAULT 0.000 COMMENT 'minute rate',
  `wd1` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Normal Day in hrs',
  `wd_ut1` int(3) NOT NULL DEFAULT 0,
  `wd_mul1` decimal(5,3) NOT NULL DEFAULT 0.000,
  `wd2` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Rest Day in hrs',
  `wd_ut2` int(3) NOT NULL DEFAULT 0,
  `wd_mul2` decimal(5,3) NOT NULL DEFAULT 0.000,
  `wd3` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Special Non-Working Day in hrs',
  `wd_ut3` int(3) NOT NULL DEFAULT 0,
  `wd_mul3` decimal(5,3) NOT NULL DEFAULT 0.000,
  `wd4` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Special Non-Working Day and Rest Day in hrs',
  `wd_ut4` int(3) NOT NULL DEFAULT 0,
  `wd_mul4` decimal(5,3) NOT NULL DEFAULT 0.000,
  `wd5` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Regular Holiday in hrs',
  `wd_ut5` int(3) NOT NULL DEFAULT 0,
  `wd_mul5` decimal(5,3) NOT NULL DEFAULT 0.000,
  `wd6` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Regular Holiday and Rest Day in hrs',
  `wd_ut6` int(3) NOT NULL DEFAULT 0,
  `wd_mul6` decimal(5,3) NOT NULL DEFAULT 0.000,
  `wd7` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'double holiday',
  `wd_ut7` int(3) NOT NULL DEFAULT 0,
  `wd_mul7` decimal(5,3) NOT NULL DEFAULT 0.000,
  `wd8` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'double holiday and rest day',
  `wd_ut8` int(3) NOT NULL DEFAULT 0,
  `wd_mul8` decimal(5,3) NOT NULL DEFAULT 0.000,
  `paid_nwh` decimal(4,2) NOT NULL DEFAULT 0.00 COMMENT 'paid NO work holidays',
  `ot1` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Normal Day in hrs',
  `ot_mul1` decimal(5,3) NOT NULL DEFAULT 0.000,
  `ot2` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Rest Day in hrs',
  `ot_mul2` decimal(5,3) NOT NULL DEFAULT 0.000,
  `ot3` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Special Non-Working Day in hrs',
  `ot_mul3` decimal(5,3) NOT NULL DEFAULT 0.000,
  `ot4` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Special Non-Working Day and Rest Day in hrs',
  `ot_mul4` decimal(5,3) NOT NULL DEFAULT 0.000,
  `ot5` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Regular Holiday in hrs',
  `ot_mul5` decimal(5,3) NOT NULL DEFAULT 0.000,
  `ot6` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Regular Holiday and Rest Day in hrs',
  `ot_mul6` decimal(5,3) NOT NULL DEFAULT 0.000,
  `ot7` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'double holiday',
  `ot_mul7` decimal(5,3) NOT NULL DEFAULT 0.000,
  `ot8` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'double holiday and rest day',
  `ot_mul8` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff1` decimal(5,2) NOT NULL DEFAULT 0.00 COMMENT 'Night Differential in hrs',
  `NightDiff_mul1` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff2` decimal(5,2) NOT NULL DEFAULT 0.00,
  `NightDiff_mul2` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff3` decimal(5,2) NOT NULL DEFAULT 0.00,
  `NightDiff_mul3` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff4` decimal(5,2) NOT NULL DEFAULT 0.00,
  `NightDiff_mul4` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff5` decimal(5,2) NOT NULL DEFAULT 0.00,
  `NightDiff_mul5` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff6` decimal(5,2) NOT NULL DEFAULT 0.00,
  `NightDiff_mul6` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff7` decimal(5,2) NOT NULL DEFAULT 0.00,
  `NightDiff_mul7` decimal(5,3) NOT NULL DEFAULT 0.000,
  `NightDiff8` decimal(5,2) NOT NULL DEFAULT 0.00,
  `NightDiff_mul8` decimal(5,3) NOT NULL DEFAULT 0.000,
  `paid_leave` decimal(3,2) NOT NULL DEFAULT 0.00,
  `unpaid_leave` decimal(3,2) NOT NULL DEFAULT 0.00,
  `benefits` decimal(7,2) NOT NULL DEFAULT 0.00,
  `adjustments` decimal(7,2) NOT NULL DEFAULT 0.00 COMMENT 'adjustments',
  `cash_bond` decimal(6,2) NOT NULL DEFAULT 0.00 COMMENT 'cash bond contribution',
  `mp2` decimal(6,2) NOT NULL DEFAULT 0.00 COMMENT 'mp2 contribution'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `positions`
--

CREATE TABLE `positions` (
  `PositionID` int(3) NOT NULL,
  `PositionName` char(150) NOT NULL,
  `RecruitmentDays` int(3) NOT NULL COMMENT 'recruitment days',
  `PositionLevel` int(1) NOT NULL COMMENT '1 if entry level, 2 if supervisory, 3 if managerial	',
  `Overview` longtext NOT NULL,
  `JobDesc` longtext NOT NULL,
  `Qualification` longtext NOT NULL,
  `Justification` longtext NOT NULL,
  `active` int(1) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `questions`
--

CREATE TABLE `questions` (
  `qid` int(2) NOT NULL,
  `question` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `sessions`
--

CREATE TABLE `sessions` (
  `UserID` int(6) UNSIGNED ZEROFILL NOT NULL COMMENT 'primary key',
  `SessionID` varchar(255) NOT NULL DEFAULT '',
  `SessionKey` varchar(32) NOT NULL,
  `SessionToken` varchar(32) NOT NULL,
  `Activity` int(12) NOT NULL COMMENT 'time()',
  `SessionIP` varchar(255) NOT NULL DEFAULT '',
  `ReferenceURL` varchar(255) NOT NULL DEFAULT ''
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci;

-- --------------------------------------------------------

--
-- Table structure for table `users`
--

CREATE TABLE `users` (
  `UserID` int(6) UNSIGNED NOT NULL,
  `FirstName` varchar(25) NOT NULL,
  `LastName` varchar(25) NOT NULL,
  `Username` varchar(100) NOT NULL,
  `Password` varchar(100) NOT NULL,
  `UserLevel` tinyint(1) NOT NULL COMMENT '1 super user; 2 admin; 3 dept chief; 4 dept sec; 5 level 1 user',
  `UserPicture` char(10) DEFAULT NULL,
  `EmployeeID` int(4) NOT NULL DEFAULT 0,
  `LoginErrors` int(2) NOT NULL DEFAULT 0 COMMENT 'number of times of login errors',
  `LastLogin` datetime DEFAULT NULL,
  `LastIP` varchar(255) DEFAULT NULL,
  `UserTheme` char(15) NOT NULL,
  `Active` tinyint(1) NOT NULL DEFAULT 1
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_general_ci ROW_FORMAT=COMPACT;

-- --------------------------------------------------------

--
-- Table structure for table `users_questions`
--

CREATE TABLE `users_questions` (
  `uqid` int(6) NOT NULL,
  `user_id` int(6) NOT NULL COMMENT 'user id',
  `qid` int(2) NOT NULL,
  `answer` char(50) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `violation_types`
--

CREATE TABLE `violation_types` (
  `vid` int(2) NOT NULL,
  `vname` char(25) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_hours`
--

CREATE TABLE `work_hours` (
  `WorkSchedID` int(3) NOT NULL,
  `in1` time NOT NULL,
  `out1` time NOT NULL,
  `in2` time NOT NULL,
  `out2` time NOT NULL,
  `NumHrs` decimal(4,2) NOT NULL,
  `OutNxtDay` int(1) NOT NULL COMMENT '1 if out is next day, 0 if out is same day'
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

-- --------------------------------------------------------

--
-- Table structure for table `work_shifts`
--

CREATE TABLE `work_shifts` (
  `wsid` int(2) NOT NULL,
  `wsname` char(20) NOT NULL
) ENGINE=InnoDB DEFAULT CHARSET=latin1 COLLATE=latin1_swedish_ci;

--
-- Indexes for dumped tables
--

--
-- Indexes for table `account`
--
ALTER TABLE `account`
  ADD PRIMARY KEY (`id`);

--
-- Indexes for table `applicants`
--
ALTER TABLE `applicants`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `applicants_attachments`
--
ALTER TABLE `applicants_attachments`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `applicants_dependents`
--
ALTER TABLE `applicants_dependents`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `applicants_eligibilities`
--
ALTER TABLE `applicants_eligibilities`
  ADD PRIMARY KEY (`eeid`);

--
-- Indexes for table `applicants_experiences`
--
ALTER TABLE `applicants_experiences`
  ADD PRIMARY KEY (`aeid`);

--
-- Indexes for table `applicants_families`
--
ALTER TABLE `applicants_families`
  ADD PRIMARY KEY (`fid`);

--
-- Indexes for table `applicants_references`
--
ALTER TABLE `applicants_references`
  ADD PRIMARY KEY (`rid`);

--
-- Indexes for table `applicants_schools`
--
ALTER TABLE `applicants_schools`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `applicants_trainings`
--
ALTER TABLE `applicants_trainings`
  ADD PRIMARY KEY (`tid`);

--
-- Indexes for table `applications`
--
ALTER TABLE `applications`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `applications_efiles`
--
ALTER TABLE `applications_efiles`
  ADD PRIMARY KEY (`aeid`);

--
-- Indexes for table `assets`
--
ALTER TABLE `assets`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `attachments_files`
--
ALTER TABLE `attachments_files`
  ADD PRIMARY KEY (`eaid`);

--
-- Indexes for table `attachment_types`
--
ALTER TABLE `attachment_types`
  ADD PRIMARY KEY (`tid`);

--
-- Indexes for table `attendance`
--
ALTER TABLE `attendance`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `attendance2`
--
ALTER TABLE `attendance2`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `benefits`
--
ALTER TABLE `benefits`
  ADD PRIMARY KEY (`bid`);

--
-- Indexes for table `categories`
--
ALTER TABLE `categories`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `companies`
--
ALTER TABLE `companies`
  ADD PRIMARY KEY (`CompanyID`);

--
-- Indexes for table `config`
--
ALTER TABLE `config`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `departments`
--
ALTER TABLE `departments`
  ADD PRIMARY KEY (`DepartmentID`);

--
-- Indexes for table `disbursements_details`
--
ALTER TABLE `disbursements_details`
  ADD PRIMARY KEY (`ddid`);

--
-- Indexes for table `disbursement_types`
--
ALTER TABLE `disbursement_types`
  ADD PRIMARY KEY (`dtid`);

--
-- Indexes for table `employees`
--
ALTER TABLE `employees`
  ADD PRIMARY KEY (`EmployeeID`);

--
-- Indexes for table `employees_attachments`
--
ALTER TABLE `employees_attachments`
  ADD PRIMARY KEY (`aid`);

--
-- Indexes for table `employees_banks`
--
ALTER TABLE `employees_banks`
  ADD PRIMARY KEY (`BankID`);

--
-- Indexes for table `employees_benefits`
--
ALTER TABLE `employees_benefits`
  ADD PRIMARY KEY (`eaid`);

--
-- Indexes for table `employees_children`
--
ALTER TABLE `employees_children`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `employees_credits`
--
ALTER TABLE `employees_credits`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `employees_dependents`
--
ALTER TABLE `employees_dependents`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `employees_disbursements`
--
ALTER TABLE `employees_disbursements`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `employees_disciplinaries`
--
ALTER TABLE `employees_disciplinaries`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `employees_eligibilities`
--
ALTER TABLE `employees_eligibilities`
  ADD PRIMARY KEY (`eeid`);

--
-- Indexes for table `employees_emergency`
--
ALTER TABLE `employees_emergency`
  ADD PRIMARY KEY (`cid`);

--
-- Indexes for table `employees_experiences`
--
ALTER TABLE `employees_experiences`
  ADD PRIMARY KEY (`eeid`);

--
-- Indexes for table `employees_families`
--
ALTER TABLE `employees_families`
  ADD PRIMARY KEY (`fid`);

--
-- Indexes for table `employees_hirings`
--
ALTER TABLE `employees_hirings`
  ADD PRIMARY KEY (`hid`);

--
-- Indexes for table `employees_histories`
--
ALTER TABLE `employees_histories`
  ADD PRIMARY KEY (`hid`);

--
-- Indexes for table `employees_histories2`
--
ALTER TABLE `employees_histories2`
  ADD PRIMARY KEY (`ehid`);

--
-- Indexes for table `employees_info`
--
ALTER TABLE `employees_info`
  ADD PRIMARY KEY (`iid`);

--
-- Indexes for table `employees_leaves`
--
ALTER TABLE `employees_leaves`
  ADD PRIMARY KEY (`elid`);

--
-- Indexes for table `employees_loans`
--
ALTER TABLE `employees_loans`
  ADD PRIMARY KEY (`lid`);

--
-- Indexes for table `employees_overtime`
--
ALTER TABLE `employees_overtime`
  ADD PRIMARY KEY (`eoid`);

--
-- Indexes for table `employees_payments`
--
ALTER TABLE `employees_payments`
  ADD PRIMARY KEY (`lpid`);

--
-- Indexes for table `employees_payrolls`
--
ALTER TABLE `employees_payrolls`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `employees_pds`
--
ALTER TABLE `employees_pds`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `employees_promotions`
--
ALTER TABLE `employees_promotions`
  ADD PRIMARY KEY (`epid`);

--
-- Indexes for table `employees_ratings`
--
ALTER TABLE `employees_ratings`
  ADD PRIMARY KEY (`rid`);

--
-- Indexes for table `employees_restdays`
--
ALTER TABLE `employees_restdays`
  ADD PRIMARY KEY (`rdid`);

--
-- Indexes for table `employees_schools`
--
ALTER TABLE `employees_schools`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `employees_separations`
--
ALTER TABLE `employees_separations`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `employees_trainings`
--
ALTER TABLE `employees_trainings`
  ADD PRIMARY KEY (`tid`);

--
-- Indexes for table `employees_types`
--
ALTER TABLE `employees_types`
  ADD PRIMARY KEY (`EmployeeTypeID`);

--
-- Indexes for table `employees_voluntaries`
--
ALTER TABLE `employees_voluntaries`
  ADD PRIMARY KEY (`wid`);

--
-- Indexes for table `leave_credits`
--
ALTER TABLE `leave_credits`
  ADD PRIMARY KEY (`lcid`);

--
-- Indexes for table `leave_types`
--
ALTER TABLE `leave_types`
  ADD PRIMARY KEY (`lid`);

--
-- Indexes for table `logs`
--
ALTER TABLE `logs`
  ADD PRIMARY KEY (`LogID`);

--
-- Indexes for table `outputs`
--
ALTER TABLE `outputs`
  ADD PRIMARY KEY (`oid`);

--
-- Indexes for table `outputs_details`
--
ALTER TABLE `outputs_details`
  ADD PRIMARY KEY (`odid`);

--
-- Indexes for table `payrolls`
--
ALTER TABLE `payrolls`
  ADD PRIMARY KEY (`pid`);

--
-- Indexes for table `payrolls_adjustments`
--
ALTER TABLE `payrolls_adjustments`
  ADD PRIMARY KEY (`PAID`);

--
-- Indexes for table `payrolls_benefits`
--
ALTER TABLE `payrolls_benefits`
  ADD PRIMARY KEY (`PBID`);

--
-- Indexes for table `payrolls_cycles`
--
ALTER TABLE `payrolls_cycles`
  ADD PRIMARY KEY (`CycleID`);

--
-- Indexes for table `payrolls_details`
--
ALTER TABLE `payrolls_details`
  ADD PRIMARY KEY (`did`);

--
-- Indexes for table `payrolls_loans`
--
ALTER TABLE `payrolls_loans`
  ADD PRIMARY KEY (`PLID`);

--
-- Indexes for table `payrolls_summary`
--
ALTER TABLE `payrolls_summary`
  ADD PRIMARY KEY (`sid`);

--
-- Indexes for table `positions`
--
ALTER TABLE `positions`
  ADD PRIMARY KEY (`PositionID`);

--
-- Indexes for table `sessions`
--
ALTER TABLE `sessions`
  ADD PRIMARY KEY (`UserID`);

--
-- Indexes for table `users`
--
ALTER TABLE `users`
  ADD PRIMARY KEY (`UserID`);

--
-- Indexes for table `violation_types`
--
ALTER TABLE `violation_types`
  ADD PRIMARY KEY (`vid`);

--
-- Indexes for table `work_hours`
--
ALTER TABLE `work_hours`
  ADD PRIMARY KEY (`WorkSchedID`);

--
-- Indexes for table `work_shifts`
--
ALTER TABLE `work_shifts`
  ADD PRIMARY KEY (`wsid`);

--
-- AUTO_INCREMENT for dumped tables
--

--
-- AUTO_INCREMENT for table `account`
--
ALTER TABLE `account`
  MODIFY `id` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants`
--
ALTER TABLE `applicants`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_attachments`
--
ALTER TABLE `applicants_attachments`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_dependents`
--
ALTER TABLE `applicants_dependents`
  MODIFY `did` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_eligibilities`
--
ALTER TABLE `applicants_eligibilities`
  MODIFY `eeid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_experiences`
--
ALTER TABLE `applicants_experiences`
  MODIFY `aeid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_families`
--
ALTER TABLE `applicants_families`
  MODIFY `fid` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_references`
--
ALTER TABLE `applicants_references`
  MODIFY `rid` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_schools`
--
ALTER TABLE `applicants_schools`
  MODIFY `sid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applicants_trainings`
--
ALTER TABLE `applicants_trainings`
  MODIFY `tid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applications`
--
ALTER TABLE `applications`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `applications_efiles`
--
ALTER TABLE `applications_efiles`
  MODIFY `aeid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `assets`
--
ALTER TABLE `assets`
  MODIFY `aid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attachments_files`
--
ALTER TABLE `attachments_files`
  MODIFY `eaid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attachment_types`
--
ALTER TABLE `attachment_types`
  MODIFY `tid` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance`
--
ALTER TABLE `attendance`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `attendance2`
--
ALTER TABLE `attendance2`
  MODIFY `aid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `benefits`
--
ALTER TABLE `benefits`
  MODIFY `bid` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `categories`
--
ALTER TABLE `categories`
  MODIFY `cid` int(2) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `departments`
--
ALTER TABLE `departments`
  MODIFY `DepartmentID` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `disbursements_details`
--
ALTER TABLE `disbursements_details`
  MODIFY `ddid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees`
--
ALTER TABLE `employees`
  MODIFY `EmployeeID` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_attachments`
--
ALTER TABLE `employees_attachments`
  MODIFY `aid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_banks`
--
ALTER TABLE `employees_banks`
  MODIFY `BankID` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_benefits`
--
ALTER TABLE `employees_benefits`
  MODIFY `eaid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_disbursements`
--
ALTER TABLE `employees_disbursements`
  MODIFY `did` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_disciplinaries`
--
ALTER TABLE `employees_disciplinaries`
  MODIFY `did` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_experiences`
--
ALTER TABLE `employees_experiences`
  MODIFY `eeid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_histories`
--
ALTER TABLE `employees_histories`
  MODIFY `hid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_leaves`
--
ALTER TABLE `employees_leaves`
  MODIFY `elid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_loans`
--
ALTER TABLE `employees_loans`
  MODIFY `lid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_overtime`
--
ALTER TABLE `employees_overtime`
  MODIFY `eoid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_payments`
--
ALTER TABLE `employees_payments`
  MODIFY `lpid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_pds`
--
ALTER TABLE `employees_pds`
  MODIFY `pid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_restdays`
--
ALTER TABLE `employees_restdays`
  MODIFY `rdid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `employees_separations`
--
ALTER TABLE `employees_separations`
  MODIFY `sid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `leave_credits`
--
ALTER TABLE `leave_credits`
  MODIFY `lcid` int(4) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `logs`
--
ALTER TABLE `logs`
  MODIFY `LogID` bigint(20) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outputs`
--
ALTER TABLE `outputs`
  MODIFY `oid` int(6) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `outputs_details`
--
ALTER TABLE `outputs_details`
  MODIFY `odid` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls`
--
ALTER TABLE `payrolls`
  MODIFY `pid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls_adjustments`
--
ALTER TABLE `payrolls_adjustments`
  MODIFY `PAID` int(11) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls_benefits`
--
ALTER TABLE `payrolls_benefits`
  MODIFY `PBID` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls_cycles`
--
ALTER TABLE `payrolls_cycles`
  MODIFY `CycleID` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls_details`
--
ALTER TABLE `payrolls_details`
  MODIFY `did` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls_loans`
--
ALTER TABLE `payrolls_loans`
  MODIFY `PLID` int(8) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `payrolls_summary`
--
ALTER TABLE `payrolls_summary`
  MODIFY `sid` int(10) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `positions`
--
ALTER TABLE `positions`
  MODIFY `PositionID` int(3) NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `users`
--
ALTER TABLE `users`
  MODIFY `UserID` int(6) UNSIGNED NOT NULL AUTO_INCREMENT;

--
-- AUTO_INCREMENT for table `work_hours`
--
ALTER TABLE `work_hours`
  MODIFY `WorkSchedID` int(3) NOT NULL AUTO_INCREMENT;
COMMIT;
