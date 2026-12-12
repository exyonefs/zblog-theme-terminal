{* Template Name:分页 *}
{php}
if (isset($pagebar) && is_object($pagebar) && (int) $pagebar->PageAll > 1 && is_object($pagebar->UrlRule)) {
    $pbNow = (int) $pagebar->PageNow;
    $pbAll = (int) $pagebar->PageAll;
    $pbNow = max(1, min($pbNow, $pbAll));
    $pbRule = $pagebar->UrlRule;
    $pbOriginal = isset($pbRule->Rules['{%page%}']) ? $pbRule->Rules['{%page%}'] : $pbNow;
    $pbText = isset($GLOBALS['terminal']['i18n']) ? $GLOBALS['terminal']['i18n'] : array();
    $pbLabel = isset($pbText['pagination']) ? $pbText['pagination'] : 'PAGINATION';
    $pbPrev = isset($pbText['prev_page']) ? $pbText['prev_page'] : 'PREV';
    $pbNext = isset($pbText['next_page']) ? $pbText['next_page'] : 'NEXT';
    $pbFirst = isset($pbText['first_page']) ? $pbText['first_page'] : 'FIRST';
    $pbLast = isset($pbText['last_page']) ? $pbText['last_page'] : 'LAST';

    // 数字按钮总数固定为 4 个：最后一页单独占一个位置，其余为连续窗口。
    $pbSlots = 4;
    $pbPages = array();
    $pbEllipsis = false;

    if ($pbAll <= $pbSlots) {
        for ($pbIndex = 1; $pbIndex <= $pbAll; $pbIndex++) {
            $pbPages[] = $pbIndex;
        }
    } else {
        $pbWindow = $pbSlots - 1;
        // 窗口以「当前页 - 1」为起点，靠近末页时整体右移，保证当前页始终在窗口内。
        $pbStart = max(1, $pbNow - 1);
        $pbStart = min($pbStart, $pbAll - $pbWindow);
        $pbStart = max(1, $pbStart);
        $pbEnd = $pbStart + $pbWindow - 1;

        for ($pbIndex = $pbStart; $pbIndex <= $pbEnd; $pbIndex++) {
            $pbPages[] = $pbIndex;
        }

        $pbEllipsis = $pbEnd < $pbAll - 1;
    }

    echo '<nav class="terminal-pagebar" aria-label="' . $pbLabel . '">';

    // 首页
    if ($pbNow > 1) {
        $pbRule->Rules['{%page%}'] = 1;
        echo '<a class="page edge first" href="' . htmlspecialchars((string) $pbRule->Make(), ENT_QUOTES) . '" aria-label="' . $pbFirst . '" title="' . $pbFirst . '" rel="first">&#8676;</a>';
    } else {
        echo '<span class="page edge first disabled" aria-disabled="true" aria-label="' . $pbFirst . '">&#8676;</span>';
    }

    if ($pbNow > 1) {
        $pbRule->Rules['{%page%}'] = $pbNow - 1;
        echo '<a class="page prev" href="' . htmlspecialchars((string) $pbRule->Make(), ENT_QUOTES) . '" aria-label="' . $pbPrev . '" rel="prev">&#8672;</a>';
    } else {
        echo '<span class="page prev disabled" aria-disabled="true" aria-label="' . $pbPrev . '">&#8672;</span>';
    }

    foreach ($pbPages as $pbPage) {
        if ((int) $pbPage === $pbNow) {
            echo '<span class="page now-page" aria-current="page">' . (int) $pbPage . '</span>';
            continue;
        }

        $pbRule->Rules['{%page%}'] = $pbPage;
        echo '<a class="page" href="' . htmlspecialchars((string) $pbRule->Make(), ENT_QUOTES) . '" title="' . (int) $pbPage . '">' . (int) $pbPage . '</a>';
    }

    if ($pbAll > $pbSlots) {
        if ($pbEllipsis) {
            echo '<span class="page-ellipsis" aria-hidden="true">...</span>';
        }

        $pbRule->Rules['{%page%}'] = $pbAll;

        if ($pbNow === $pbAll) {
            echo '<span class="page now-page" aria-current="page">' . $pbAll . '</span>';
        } else {
            echo '<a class="page" href="' . htmlspecialchars((string) $pbRule->Make(), ENT_QUOTES) . '" title="' . $pbAll . '">' . $pbAll . '</a>';
        }
    }

    if ($pbNow < $pbAll) {
        $pbRule->Rules['{%page%}'] = $pbNow + 1;
        echo '<a class="page next" href="' . htmlspecialchars((string) $pbRule->Make(), ENT_QUOTES) . '" aria-label="' . $pbNext . '" rel="next">&#8674;</a>';
    } else {
        echo '<span class="page next disabled" aria-disabled="true" aria-label="' . $pbNext . '">&#8674;</span>';
    }

    // 尾页
    if ($pbNow < $pbAll) {
        $pbRule->Rules['{%page%}'] = $pbAll;
        echo '<a class="page edge last" href="' . htmlspecialchars((string) $pbRule->Make(), ENT_QUOTES) . '" aria-label="' . $pbLast . '" title="' . $pbLast . '" rel="last">&#8677;</a>';
    } else {
        echo '<span class="page edge last disabled" aria-disabled="true" aria-label="' . $pbLast . '">&#8677;</span>';
    }

    echo '</nav>';

    $pbRule->Rules['{%page%}'] = $pbOriginal;
}
{/php}
