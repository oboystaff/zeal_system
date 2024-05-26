<?php

namespace App\Jobs\Customer;

use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;
use App\Actions\SMS\SendSMS;
use App\Models\Customer;

class SendCustomerSMS implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    protected $customer;

    /**
     * Create a new job instance.
     */
    public function __construct(Customer $customer)
    {
        $this->customer = $customer;
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $msg = "Hello " . $this->customer->name . ", You have been successfully registered on the ";
        $msg .= "Zoil Services Limited! Your Customer ID is " . $this->customer->customer_id . ".";
        $msg .= " Thank you for choosing Zoil Services Limited. We look forward to serving you.";
        $msg .= "For further inquiries, please call this number " . env('COMPANY_CONTACT');

        $phone = $this->customer->phone;

        SendSMS::sendSMS($phone, $msg);
    }
}
