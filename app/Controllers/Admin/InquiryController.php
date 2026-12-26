<?php
/**
 * Admin Inquiry Controller
 */

namespace App\Controllers\Admin;

use App\Core\Request;
use App\Core\Response;
use App\Models\Inquiry;
use App\Services\ActivityService;

class InquiryController extends AdminController
{
    private Inquiry $inquiryModel;
    private ActivityService $activityService;

    public function __construct()
    {
        parent::__construct();
        $this->inquiryModel = new Inquiry();
        $this->activityService = new ActivityService();
    }

    public function index(Request $request): void
    {
        $page = (int)$request->query('page', 1);
        $status = trim((string)$request->query('status', ''));
        $service = trim((string)$request->query('service', ''));
        $search = trim((string)$request->query('q', ''));
        
        $filters = [];
        
        // Status filter
        if (!empty($status)) {
            if ($status === 'resolved') {
                $filters['status'] = ['$regex' => '^(resolved|closed)$', '$options' => 'i'];
            } else {
                $filters['status'] = ['$regex' => '^' . preg_quote($status, '/') . '$', '$options' => 'i'];
            }
        }
        
        // Service filter
        if (!empty($service)) {
            $filters['service'] = ['$regex' => preg_quote($service, '/'), '$options' => 'i'];
        }

        // Search filter across text fields
        if (!empty($search)) {
            $regex = ['$regex' => preg_quote($search, '/'), '$options' => 'i'];
            $filters['$or'] = [
                ['name' => $regex],
                ['email' => $regex],
                ['phone' => $regex],
                ['company' => $regex],
                ['service' => $regex],
                ['message' => $regex],
            ];
        }

        $inquiries = $this->inquiryModel->paginate($filters, $page, 15);

        // Stats calculation for the small metric filter cards
        $stats = [
            'total' => $this->inquiryModel->count([]),
            'new' => $this->inquiryModel->count(['status' => ['$regex' => '^new$', '$options' => 'i']]),
            'contacted' => $this->inquiryModel->count(['status' => ['$regex' => '^contacted$', '$options' => 'i']]),
            'resolved' => $this->inquiryModel->count(['status' => ['$regex' => '^(resolved|closed)$', '$options' => 'i']])
        ];

        // Fetch distinct services for service filter dropdown
        $allInquiries = $this->inquiryModel->find([], ['projection' => ['service' => 1]]);
        $servicesList = [];
        foreach ($allInquiries as $inq) {
            $srv = trim($inq['service'] ?? '');
            if (!empty($srv) && !in_array($srv, $servicesList)) {
                $servicesList[] = $srv;
            }
        }
        sort($servicesList);

        $this->renderAdmin('admin.inquiries.index', [
            'title' => 'Contact Inquiries',
            'inquiries' => $inquiries,
            'status' => $status,
            'service' => $service,
            'search' => $search,
            'stats' => $stats,
            'servicesList' => $servicesList
        ]);
    }

    public function show(Request $request, array $params): void
    {
        $id = $params['id'] ?? '';
        $inquiry = $this->inquiryModel->findById($id);

        if (!$inquiry) {
            Response::notFound();
        }

        // If new, mark as contacted/read automatically
        if (($inquiry['status'] ?? '') === 'new') {
            $this->inquiryModel->updateStatus($id, 'contacted');
            $inquiry['status'] = 'contacted';
        }

        $this->renderAdmin('admin.inquiries.show', [
            'title' => 'View Inquiry',
            'inquiry' => $inquiry
        ]);
    }

    public function updateStatus(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $status = $request->input('status');

        if ($id && in_array($status, ['new', 'contacted', 'resolved'])) {
            $this->inquiryModel->update($id, ['status' => $status]);
            $this->activityService->log('update', 'inquiry', $id, "Updated inquiry status to {$status}");
            Response::back('Status updated successfully.', 'success');
        }

        Response::back('Invalid request.', 'error');
    }

    public function reply(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        $message = $request->input('message');

        $inquiry = $this->inquiryModel->findById($id);
        if (!$inquiry || empty($message)) {
            Response::back('Invalid request or empty message.', 'error');
        }

        // Get site settings for logo and company name
        $settings = (new \App\Models\SiteSettings())->getSettings();
        $companyName = $settings['company']['name'] ?? 'GRM Web Studio';

        // Use MailService to send the email directly
        $mailService = new \App\Services\MailService();
        $subject = "Re: Your Inquiry - " . $companyName;
        $htmlBody = "<h3>Hello {$inquiry['name']},</h3>
                     <p>" . nl2br(htmlspecialchars($message)) . "</p>
                     <br/>
                     <p>Best regards,<br/><strong>{$companyName} Team</strong></p>";

        $sent = $mailService->send($inquiry['email'], $inquiry['name'], $subject, $htmlBody);

        if (!$sent) {
            Response::back('Failed to send email. Please check SMTP configuration.', 'error');
            return;
        }

        // Store reply in database
        $this->inquiryModel->addReply($id, [
            'message' => $message,
            'sentBy' => 'Admin'
        ]);

        // Update status to contacted automatically
        $this->inquiryModel->update($id, ['status' => 'contacted']);
        $this->activityService->log('reply', 'inquiry', $id, "Replied to inquiry via Email");

        Response::back('Reply sent and logged successfully for ' . htmlspecialchars($inquiry['email']) . '!', 'success');
    }

    public function delete(Request $request, array $params): void
    {
        $this->checkCsrf();
        $id = $params['id'] ?? '';
        
        $this->inquiryModel->delete($id);
        $this->activityService->log('delete', 'inquiry', $id);

        Response::redirect('/admin/inquiries', 'Inquiry deleted.');
    }
}
