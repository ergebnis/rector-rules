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

use Psr\Log;

final class ReportController
{
    public function __construct(
        private AnnualReport $report,
        private AnnualReportRowsBuilder $rowsBuilder,
        private Log\LoggerInterface $logger,
    ) {
    }
}

?>
