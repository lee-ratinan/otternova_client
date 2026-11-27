<?php

/**
 * Otternova's review and moderation of the session business and its products and services, as the API gives it
 * (review_status, moderation_status, moderation_notice); see the partial partials/moderation_notice
 */
return [
    'title'           => [
        'F' => 'Otternova ทำเครื่องหมายไว้',
        'P' => 'รอการตรวจสอบอีกครั้ง',
        'B' => 'ถูกระงับโดย Otternova',
        'R' => 'ถูกนำออกโดย Otternova',
    ],
    // the banner's text, by what it is about and its state
    'body'            => [
        'artifact' => [
            'F' => 'Otternova ขอให้คุณแก้ไขสินค้าหรือบริการนี้ ยังคงขายได้ตามปกติ เมื่อบันทึกการแก้ไขจะถูกส่งกลับไปตรวจสอบอีกครั้ง',
            'P' => 'ขอบคุณสำหรับการแก้ไข Otternova จะตรวจสอบสินค้าหรือบริการนี้อีกครั้ง',
            'B' => 'Otternova ได้หยุดขายสินค้าหรือบริการนี้ กรุณาแก้ไขตามที่แจ้งแล้วบันทึก จะถูกตรวจสอบอีกครั้ง และกลับมาขายได้เมื่อ Otternova ยกเลิกการระงับ',
            'R' => 'Otternova ได้นำสินค้าหรือบริการนี้ออกอย่างถาวร ไม่สามารถแก้ไขหรือขายได้อีก คำสั่งซื้อที่มีอยู่ยังคงได้รับการดำเนินการ',
        ],
        'business' => [
            'F' => 'Otternova ขอให้คุณแก้ไขข้อมูลธุรกิจ ร้านยังเปิดอยู่ เมื่อบันทึกการแก้ไขจะถูกส่งกลับไปตรวจสอบอีกครั้ง',
            'P' => 'ขอบคุณสำหรับการแก้ไข Otternova จะตรวจสอบธุรกิจของคุณอีกครั้ง',
            'B' => 'Otternova ได้ปิดร้านของคุณบน OtterNovaMart กรุณาแก้ไขตามที่แจ้งแล้วบันทึกข้อมูลธุรกิจ จะถูกตรวจสอบอีกครั้ง และเปิดร้านได้เมื่อ Otternova ยกเลิกการระงับ',
            'R' => 'Otternova ได้นำธุรกิจของคุณออกจาก OtterNovaMart อย่างถาวร ไม่สามารถเปิดหรือแก้ไขได้ คำสั่งซื้อที่มีอยู่ยังคงได้รับการดำเนินการ',
        ],
    ],
    'pending-too'     => 'การแก้ไขของคุณกำลังรอการตรวจสอบอีกครั้ง',
    'reason'          => 'เหตุผล',
    'message'         => 'ข้อความจาก Otternova',
    'on'              => 'เมื่อ {0}',
    // the list's badges
    'badge'           => [
        'F' => 'ถูกทำเครื่องหมาย',
        'P' => 'รอตรวจสอบอีกครั้ง',
        'B' => 'ถูกระงับ',
        'R' => 'ถูกนำออก',
    ],
    'column'          => 'การตรวจสอบ',
    'variant-blocked' => 'ถูกระงับโดย Otternova: ไม่สามารถเปิดขายได้จนกว่า Otternova จะยกเลิกการระงับ',
    'variant-removed' => 'ถูกนำออกโดย Otternova: ไม่สามารถแก้ไขได้',
    'status-blocked'  => 'ถูกระงับโดย Otternova: ไม่สามารถเปิดใช้งานได้จนกว่า Otternova จะยกเลิกการระงับ',
    'open-locked'     => 'Otternova ได้ระงับหรือนำธุรกิจนี้ออก จึงไม่สามารถเปิดร้านได้',
    // the line above every page, while the business is flagged, blocked, removed or awaiting re-review
    'strip'           => [
        'F' => 'Otternova ขอให้คุณแก้ไขข้อมูลธุรกิจ',
        'P' => 'การแก้ไขข้อมูลธุรกิจของคุณกำลังรอการตรวจสอบอีกครั้ง',
        'B' => 'ร้านของคุณบน OtterNovaMart ถูกปิดจนกว่า Otternova จะยกเลิกการระงับ',
        'R' => 'ธุรกิจของคุณถูกนำออกจาก OtterNovaMart แล้ว',
    ],
    'strip-link'      => 'ดูธุรกิจของคุณ',
    // reason_code
    'reason_code'     => [
        'PROHIBITED'            => 'สินค้าต้องห้ามหรือถูกจำกัด',
        'MISLEADING'            => 'ข้อมูลทำให้เข้าใจผิดหรือไม่ถูกต้อง',
        'INTELLECTUAL_PROPERTY' => 'ปัญหาทรัพย์สินทางปัญญา',
        'AUDIENCE'              => 'ไม่เหมาะกับกลุ่มผู้ชม',
        'BUSINESS_TYPE'         => 'ไม่ตรงกับประเภทธุรกิจ',
        'PRICING'               => 'ปัญหาด้านราคา',
        'OTHER'                 => 'อื่น ๆ',
    ],
];
