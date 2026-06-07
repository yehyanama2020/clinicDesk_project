<?php

/**
 * كلاس تقسيم النتائج إلى صفحات
 * ----------------------------
 * مسؤول عن:
 * - حساب عدد الصفحات
 * - معرفة وجود صفحة سابقة
 * - معرفة وجود صفحة تالية
 * - حساب OFFSET لاستعلامات SQL
 */

class Paginator
{
    /**
     * إجمالي السجلات
     */
    private $totalItems;

    /**
     * عدد العناصر في الصفحة
     */
    private $itemsPerPage;

    /**
     * الصفحة الحالية
     */
    private $currentPage;

    /**
     * إنشاء كائن جديد من Paginator
     */
    public function __construct(
        $totalItems,
        $itemsPerPage,
        $currentPage
    ) {
        $this->totalItems = $totalItems;
        $this->itemsPerPage = $itemsPerPage;
        $this->currentPage = max(1, (int)$currentPage);
    }

    /**
     * حساب عدد الصفحات الكلي
     *
     * @return int
     */
    public function totalPages()
    {
        return (int) ceil(
            $this->totalItems /
            $this->itemsPerPage
        );
    }

    /**
     * هل توجد صفحة سابقة؟
     *
     * @return bool
     */
    public function hasPrev()
    {
        return $this->currentPage > 1;
    }

    /**
     * هل توجد صفحة تالية؟
     *
     * @return bool
     */
    public function hasNext()
    {
        return $this->currentPage <
               $this->totalPages();
    }

    /**
     * حساب OFFSET لاستعلام SQL
     *
     * @return int
     */
    public function offset()
    {
        return (
            ($this->currentPage - 1)
            *
            $this->itemsPerPage
        );
    }
}