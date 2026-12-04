<?php

namespace Source\Enum;

enum TransactionStatus: String {
    
    public const STATUS_PENDING = 'pending';
    public const STATUS_APPROVED = 'approved';
    public const STATUS_DECLINED = 'declined';
}