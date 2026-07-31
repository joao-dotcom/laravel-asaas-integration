<?php

namespace App\Services;

use App\Repositories\InvoicesRepository;

class WebhookService
{
    protected $accepted;

    public function __construct()
    {
        $this->accepted = ["PAYMENT_RECEIVED", "PAYMENT_CONFIRMED", "PAYMENT_DELETED"];
    }

    public function receive($request)
    {

        if (!in_array($request['event'], $this->accepted)) {
            return "Evento não previsto no webhook";
        }

        $invoice = InvoicesRepository::findInvoiceById(strval($request['payment']['id']));

        if ($request['event'] == "PAYMENT_RECEIVED" || $request['event'] == "PAYMENT_CONFIRMED") {

            if ($invoice) {
                $set_as_paid = InvoicesRepository::setInvoiceAsPaid($request['payment']['id']);

                if (!$set_as_paid) {
                    return 'Erro ao atualizar a cobrança no sistema.';
                }
            }

            return 'Pagamento Recebido ' . $request['payment']['id'];
        }

        if ($request['event'] == 'PAYMENT_DELETED') {

            if ($invoice) {
                $delete_invoice = InvoicesRepository::deleteInvoice($request['payment']['id']);

                if (!$delete_invoice) {
                    return 'Erro ao deletar a cobrança no sistema.';
                }

                return 'Cobrança Deletado com Sucesso!';
            }
        }
    }
}
