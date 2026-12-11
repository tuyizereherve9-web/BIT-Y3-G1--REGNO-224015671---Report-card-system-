<?php
// Grade scale used everywhere (saving marks, report card, API).
class Grade {
    public static function fromMarks($marks) {
        if ($marks >= 80) { return 'A'; }
        if ($marks >= 70) { return 'B'; }
        if ($marks >= 60) { return 'C'; }
        if ($marks >= 50) { return 'D'; }
        if ($marks >= 40) { return 'E'; }
        return 'F';
    }

    public static function remark($average) {
        if ($average >= 80) { return 'Excellent performance'; }
        if ($average >= 70) { return 'Very good, keep it up'; }
        if ($average >= 60) { return 'Good work'; }
        if ($average >= 50) { return 'Fair, more effort needed'; }
        if ($average >= 40) { return 'Weak, needs improvement'; }
        return 'Poor, urgent support required';
    }
}
