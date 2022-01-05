<?php

namespace Checkbox;

class Support
{
    /**
     * Preprocess receipt footer
     *
     * @param WC_Order $order instance of order
     * @param string $message
     * @return string
     */
    public static function processReceiptFooter(\WC_Order $order, string $message): string
    {
        if (stripos($message, '[order_id]')) {
            $message = str_replace('[order_id]', $order->get_id(), $message);
        }
        if (stripos($message, '[website_title]')) {
            $message = str_replace('[website_title]', get_bloginfo('name'), $message);
        }
        if (stripos($message, '[order_created_date]')) {
            $created_date = new \DateTime($order->get_date_created());
            $message = str_replace('[order_created_date]', $created_date->format('d-m-Y H:i:s'), $message);
        }
        if (stripos($message, '[order_paid_date]')) {
            $paid_date = new \DateTime($order->get_date_paid());
            $message = str_replace('[order_paid_date]', $paid_date->format('d-m-Y H:i:s'), $message);
        }

        return $message;
    }
}
