<?php

declare(strict_types=1);

namespace Vanadi\L10nKe\Charts;

use Vanadi\Account\Contracts\ChartTemplate;
use Vanadi\Account\Enums\AccountType;
use Vanadi\Account\Enums\JournalType;
use Vanadi\Account\Enums\TaxAmountType;
use Vanadi\Account\Models\Account;
use Vanadi\Account\Models\Company;
use Vanadi\Account\Models\Journal;
use Vanadi\Account\Models\Tax;
use Vanadi\Account\Models\TaxGroup;
use Vanadi\L10nKe\Models\Branch;

/**
 * Kenya CoA + eTIMS tax types A–E (KRA OSCU):
 * A exempt 0% · B standard 16% · C zero-rated 0% · D non-VAT 0% · E reduced 8%.
 */
final class KeChartTemplate implements ChartTemplate
{
    public function code(): string
    {
        return 'ke';
    }

    public function countryIso(): string
    {
        return 'KE';
    }

    public function name(): string
    {
        return 'Kenya';
    }

    public function install(Company $company): void
    {
        $receivable = $this->account($company, '1100', 'Accounts Receivable', AccountType::AssetReceivable, true);
        $bank = $this->account($company, '1000', 'Bank', AccountType::AssetCash, true);
        $payable = $this->account($company, '2000', 'Accounts Payable', AccountType::LiabilityPayable, true);
        $vatOutput = $this->account($company, '2110', 'VAT Output', AccountType::LiabilityCurrent);
        $vatInput = $this->account($company, '1110', 'VAT Input', AccountType::AssetCurrent);
        $income = $this->account($company, '4000', 'Sales', AccountType::Income);
        $expense = $this->account($company, '5000', 'Cost of Sales', AccountType::Expense);

        $group = TaxGroup::query()->create([
            'company_id' => $company->id,
            'name' => 'Kenya VAT',
        ]);

        $this->tax($company, $group, 'Exempt (A)', '0', 'A', $vatOutput, $vatOutput);
        $saleB = $this->tax($company, $group, 'VAT 16% (B)', '16', 'B', $vatOutput, $vatOutput);
        $this->tax($company, $group, 'Zero-rated (C)', '0', 'C', $vatOutput, $vatOutput);
        $this->tax($company, $group, 'Non-VAT (D)', '0', 'D', $vatOutput, $vatOutput);
        $this->tax($company, $group, 'VAT 8% (E)', '8', 'E', $vatOutput, $vatOutput);

        $purchaseB = Tax::query()->create([
            'company_id' => $company->id,
            'tax_group_id' => $group->id,
            'name' => 'VAT 16% Input (B)',
            'amount_type' => TaxAmountType::Percent,
            'amount' => '16',
            'price_include' => false,
            'type_tax_use' => 'purchase',
            'invoice_account_id' => $vatInput->id,
            'refund_account_id' => $vatInput->id,
            'external_code' => 'B',
        ]);

        Journal::query()->create([
            'company_id' => $company->id,
            'code' => 'INV',
            'name' => 'Customer Invoices',
            'type' => JournalType::Sale,
            'sequence_prefix' => 'INV/',
            'sequence_next' => 1,
        ]);

        Journal::query()->create([
            'company_id' => $company->id,
            'code' => 'BILL',
            'name' => 'Vendor Bills',
            'type' => JournalType::Purchase,
            'sequence_prefix' => 'BILL/',
            'sequence_next' => 1,
        ]);

        Journal::query()->create([
            'company_id' => $company->id,
            'code' => 'BNK',
            'name' => 'Bank',
            'type' => JournalType::Bank,
            'default_account_id' => $bank->id,
            'sequence_prefix' => 'BNK/',
            'sequence_next' => 1,
        ]);

        Journal::query()->create([
            'company_id' => $company->id,
            'code' => 'CASH',
            'name' => 'Cash',
            'type' => JournalType::Cash,
            'default_account_id' => $bank->id,
            'sequence_prefix' => 'CASH/',
            'sequence_next' => 1,
        ]);

        $hqBranch = config('vanadi-l10n-ke.default_branch_id', '00');

        Branch::query()->create([
            'company_id' => $company->id,
            'name' => 'Head Office',
            'etims_bhf_id' => $hqBranch,
            'is_headquarters' => true,
        ]);

        $company->forceFill([
            'country_code' => 'KE',
            'currency' => $company->currency ?: 'KES',
            'chart_template' => 'ke',
            'account_receivable_id' => $receivable->id,
            'account_payable_id' => $payable->id,
            'income_account_id' => $income->id,
            'expense_account_id' => $expense->id,
            'default_sale_tax_id' => $saleB->id,
            'default_purchase_tax_id' => $purchaseB->id,
            'etims_branch_id' => $hqBranch,
        ])->save();
    }

    private function account(
        Company $company,
        string $code,
        string $name,
        AccountType $type,
        bool $reconcile = false,
    ): Account {
        return Account::query()->create([
            'company_id' => $company->id,
            'code' => $code,
            'name' => $name,
            'account_type' => $type,
            'reconcile' => $reconcile,
        ]);
    }

    private function tax(
        Company $company,
        TaxGroup $group,
        string $name,
        string $rate,
        string $etimsCode,
        Account $invoiceAccount,
        Account $refundAccount,
    ): Tax {
        return Tax::query()->create([
            'company_id' => $company->id,
            'tax_group_id' => $group->id,
            'name' => $name,
            'amount_type' => TaxAmountType::Percent,
            'amount' => $rate,
            'price_include' => false,
            'type_tax_use' => 'sale',
            'invoice_account_id' => $invoiceAccount->id,
            'refund_account_id' => $refundAccount->id,
            'external_code' => $etimsCode,
        ]);
    }
}
