<?php

namespace App\Repositories;

use App\Models\Invoices;

class InvoicesRepository
{
    public static function storeInvoiceDB(array $data):? Invoices
    {
        return Invoices::create($data);
    }

    public static function findInvoiceById(string $id):? Invoices
    {
        return Invoices::where('payment_id',$id)->first();
    }

    public static function deleteInvoice(string $id): bool
    {
        $invoice = self::findInvoiceById($id);

        if(!$invoice){
            return false;
        }

        $invoice->delete();

        return true;
    }

    public static function setInvoiceAsPaid(string $id): bool
    {
        $invoice = self::findInvoiceById($id);

        if(!$invoice){
            return false;
        }

        $invoice_update = $invoice->update([
            "payment_status" => true
        ]);

        if(!$invoice_update){
            return false;
        }

        return true;
    }
}
