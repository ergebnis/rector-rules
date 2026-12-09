<?php

namespace App\Reporting\Annual\Display;

use Psr\Log\LoggerInterface;

final class ReportController
{
    public function __construct(
        private AnnualReport $report,
        private AnnualReportRowsBuilder $rowsBuilder,
        private LoggerInterface $logger,
    ) {
    }
}

?>
-----
<?php

namespace App\Reporting\Annual\Display;

use App\Reporting;
use Psr\Log;

final class ReportController
{
    public function __construct(
        private Reporting\Annual\Display\AnnualReport $report,
        private Reporting\Annual\Display\AnnualReportRowsBuilder $rowsBuilder,
        private Log\LoggerInterface $logger,
    ) {
    }
}

?>
