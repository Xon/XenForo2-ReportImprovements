<?php

// Run with php tests/report_comment_reactions.php, without a XenForo installation.
namespace XF\Entity
{
    interface ViewableInterface {}
    interface DatableInterface {}
    interface ContainableInterface {}
    interface LinkableInterface {}
    trait ReactionTrait {}
    trait ContainableTrait {}
    trait DatableTrait {}
}

namespace SV\ReportImprovements\XF\Entity
{
    class XFCP_ReportComment
    {
        public $user_id = 1;
        public $is_report;
        public $Report;
    }
}

namespace
{
    use SV\ReportImprovements\XF\Entity\ReportComment;

    class XF
    {
        public static $visitor;
        public static $options;

        public static function visitor() { return self::$visitor; }
        public static function options() { return self::$options; }
        public static function phraseDeferred($name) { return $name; }
    }

    require __DIR__ . '/../upload/src/addons/SV/ReportImprovements/XF/Entity/ReportComment.php';

    $comment = new ReportComment();
    $comment->Report = new class
    {
        public $allowed;

        public function hasReportPermission($permission)
        {
            return $permission === 'reportReact' && $this->allowed;
        }
    };

    foreach ([
        // Setting, user report, visitor ID, permission, expected result
        [null,  true,  2, true,  true],
        [false, true,  2, true,  true],
        [false, false, 2, true,  true],
        [true,  true,  2, true,  false],
        [true,  false, 2, true,  true],
        [true,  false, 2, false, false],
        [true,  false, 0, true,  false],
        [true,  false, 1, true,  false],
    ] as [$setting, $isReport, $visitorId, $allowed, $expected])
    {
        XF::$options = (object)($setting === null ? [] : ['svDisableReactionsOnUserReports' => $setting]);
        XF::$visitor = (object)['user_id' => $visitorId];
        $comment->is_report = $isReport;
        $comment->Report->allowed = $allowed;
        if ($comment->canReact() !== $expected)
        {
            throw new RuntimeException('Unexpected canReact result for ' . json_encode(compact(
                'setting', 'isReport', 'visitorId', 'allowed', 'expected'
            )));
        }
    }

    echo "Report comment reaction checks passed.\n";
}
