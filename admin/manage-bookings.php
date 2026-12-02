<?php
require_once '../layout/main-layout.php';

renderDashboardHeader('Booking Approvals Hub', 'bookings', 'admin');

$bookingService = new \Backend\Services\BookingService;

$allBookings = $bookingService->getAllBookings();
?>

<!-- Status Alerts Channels -->
<?php if (isset($_SESSION['booking_admin_success'])): ?>
    <div style="background: rgba(46, 213, 115, 0.1); border: 1px solid #2ed573; color: #2ed573; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
        <i class="fa-solid fa-circle-check"></i> <?php echo $_SESSION['booking_admin_success']; unset($_SESSION['booking_admin_success']); ?>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['booking_admin_error'])): ?>
    <div style="background: rgba(255, 74, 74, 0.1); border: 1px solid #ff4a4a; color: #ff4a4a; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $_SESSION['booking_admin_error']; unset($_SESSION['booking_admin_error']); ?>
    </div>
<?php endif; ?>

<div class="data-table-container">
    <div class="table-header-block">
        <h2>Incoming Client Requests Pipeline</h2>
    </div>
    
    <!-- Responsive Table Wrapper -->
    <div class="table-responsive-wrapper">
        <table class="veloce-table responsive-booking-table">
            <thead>
                <tr>
                    <th>Client Record</th>
                    <th>Target Car Asset</th>
                    <th>Timeline Window</th>
                    <th>Gross Price</th>
                    <th>Payment Method</th>
                    <th>Current Pipeline State</th>
                    <th style="text-align: right;">Operational Decisions</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($allBookings)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #5f758e; padding: 3rem 1rem;">No rental traffic requests processed within database layers.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($allBookings as $row): ?>
                        <tr>
                            <td data-label="Client Record">
                                <strong><?php echo htmlspecialchars($row['user_name']); ?></strong><br>
                                <span style="font-size: 0.75rem; color: #8da2bb;"><?php echo htmlspecialchars($row['user_email']); ?></span>
                            </td>
                            <td data-label="Target Car Asset">
                                <strong><?php echo htmlspecialchars($row['brand'] . ' ' . $row['model']); ?></strong><br>
                                <span style="font-size: 0.75rem; color: #5f758e; text-transform: uppercase;"><?php echo htmlspecialchars($row['plate_number']); ?></span>
                            </td>
                            <td data-label="Timeline Window">
                                <span style="color: #e2eafc;"><?php echo date('M d', strtotime($row['pickup_date'])); ?> - <?php echo date('M d, Y', strtotime($row['return_date'])); ?></span><br>
                                <span style="font-size: 0.75rem; color: #8da2bb;"><?php echo $row['total_days']; ?> Days</span>
                            </td>
                            <td data-label="Gross Price"><strong style="color: #2ed573;">₱<?php echo number_format($row['total_price'], 2); ?></strong></td>
                            
                            <!-- PAYMENT METHOD & DETAILS -->
                            <td data-label="Payment Method">
                                <span style="font-weight: 600; color: #e2eafc;"><?php echo htmlspecialchars($row['payment_method'] ?? 'N/A'); ?></span>
                                <?php if (!empty($row['payment_details'])): ?>
                                    <br><span style="font-size: 0.75rem; color: #8da2bb;"><?php echo htmlspecialchars($row['payment_details']); ?></span>
                                <?php endif; ?>
                            </td>

                            <td data-label="Pipeline State">
                                <?php
                                $status = $row['booking_status'];
                                $badge = 'pending';
                                if ($status === 'Approved' || $status === 'Active' || $status === 'Completed') {
                                    $badge = 'active';
                                } elseif ($status === 'Cancelled' || $status === 'Declined' || $status === 'Rejected') {
                                    $badge = 'unpaid';
                                }
                                ?>
                                <span class="status-badge <?php echo $badge; ?>"><?php echo htmlspecialchars($status); ?></span>
                            </td>
                            <td data-label="Operational Decisions" class="actions-cell" style="text-align: right;">
                                <div class="action-buttons-group">
                                    <!-- VIEW PAYMENT PROOF BUTTON -->
                                    <?php if (!empty($row['payment_proof'])): ?>
                                        <button onclick="openProofModal('<?= APP_URL . '/data/payments/' . htmlspecialchars($row['payment_proof'], ENT_QUOTES) ?>', '<?php echo htmlspecialchars($row['payment_reference'], ENT_QUOTES); ?>')" class="btn-action btn-proof">
                                            <i class="fa-solid fa-receipt"></i> View Proof
                                        </button>
                                    <?php endif; ?>

                                    <?php if ($status === 'Cancelled' && !empty($row['cancel_reason'])): ?>
                                        <button type="button" class="btn-action btn-reason" onclick="openReasonModal('<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['cancel_reason'], ENT_QUOTES); ?>')">
                                                <i class="fa-solid fa-circle-xmark"></i> View Reason
                                            </button>
                                    <?php endif; ?>

                                    <!-- OPERATIONAL DECISIONS -->
                                    <?php if ($status === 'Pending'): ?>
                                        <button onclick="openStatusConfirmModal(<?php echo $row['booking_id']; ?>, 'approve', '<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['user_name'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['payment_method'] ?? '', ENT_QUOTES); ?>')" class="btn-action btn-approve"><i class="fa-solid fa-check"></i> Approve</button>
                                        <button onclick="openStatusConfirmModal(<?php echo $row['booking_id']; ?>, 'decline', '<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['user_name'], ENT_QUOTES); ?>')" class="btn-action btn-decline"><i class="fa-solid fa-xmark"></i> Decline</button>
                                    
                                    <?php elseif ($status === 'Approved'): ?>
                                        <button onclick="openStatusConfirmModal(<?php echo $row['booking_id']; ?>, 'active', '<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['user_name'], ENT_QUOTES); ?>')" class="btn-action btn-complete-trans"><i class="fa-solid fa-circle-check"></i> Complete Transaction</button>

                                        <button onclick="openStatusConfirmModal(<?php echo $row['booking_id']; ?>, 'deleted', '<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['user_name'], ENT_QUOTES); ?>')" class="btn-action btn-delete-trans"><i class="fa-solid fa-trash"></i> Delete Transaction</button>
                                    
                                    <?php elseif ($status === 'Active'): ?>
                                        <button onclick="openStatusConfirmModal(<?php echo $row['booking_id']; ?>, 'complete', '<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['user_name'], ENT_QUOTES); ?>')" class="btn-action btn-mark-complete"><i class="fa-solid fa-flag-checkered"></i> Mark Complete</button>

                                    <?php else: ?>
                                        <span class="no-actions-text">No actions remaining</span>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<!-- ========================================== -->
<!-- REJECTION REASON DISPLAY MODAL -->
<!-- ========================================== -->
<div id="rejectionReasonModal" class="system-modal-overlay">
    <div class="system-modal-box reason-modal-box">
        <div class="modal-warn-icon" style="color: #ff4a4a; font-size: 2rem; margin-bottom: 0.5rem;">
            <i class="fa-solid fa-circle-xmark"></i>
        </div>
        <h3>Reservation Declined</h3>
        <p id="reasonModalSubHeader" style="font-size: 0.85rem; color: #8da2bb; margin-bottom: 1rem;"></p>
        
        <div class="reason-content-box">
            <label class="reason-box-label">Reason Recorded:</label>
            <p id="reasonModalTextContent"></p>
        </div>

        <div class="modal-actions-wrapper">
            <button type="button" class="btn-cancel" onclick="closeReasonModal()" style="width: 100%;">Dismiss</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- ACTION DECISION CONFIRMATION MODAL -->
<!-- ========================================== -->
<div id="statusConfirmModal" class="system-modal-overlay">
    <div class="system-modal-box">
        <div id="modalActionIcon" class="modal-warn-icon">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3 id="modalTitle">Confirm Action</h3>
        <p id="modalDescription">Are you sure you want to proceed?</p>
        <span class="modal-subtext" id="modalSubtext">This action impacts active booking states.</span>
        
        <form id="statusActionForm" action="<?= APP_URL ?>/api/status/decline-status" method="POST">
            <input type="hidden" name="id" id="formBookingId" value="">

            <!-- Approval Payment Details Container -->
            <div id="paymentDetailsContainer" style="display:none; text-align: left; margin: 1rem 0;">
                <label id="paymentDetailsLabel" style="color: #8da2bb; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 0.3rem;">
                    Payment Details / Instructions <span style="color:#2ed573;">*</span>
                </label>
                <textarea name="payment_details" id="paymentDetailsInput" rows="3" 
                    placeholder="Provide account details, reference numbers, or payment instructions for the client..."
                    style="width: 100%; background: #060b13; border: 1px solid #1c2e4a; color: #fff; border-radius: 6px; padding: 0.5rem; box-sizing: border-box;"></textarea>
            </div>

            <!-- Rejection Reason Textarea -->
            <div id="rejectionContainer" style="display:none; text-align: left; margin: 1rem 0;">
                <label style="color: #8da2bb; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 0.3rem;">
                    Rejection Reason <span style="color:#ff4a4a;">*</span>
                </label>
                <textarea name="rejection_reason" id="rejectionReasonInput" rows="3" 
                    placeholder="Specify reason for decline (e.g. Schedule overlap, Maintenance)..."
                    style="width: 100%; background: #060b13; border: 1px solid #1c2e4a; color: #fff; border-radius: 6px; padding: 0.5rem; box-sizing: border-box;"></textarea>
            </div>

            <div class="modal-actions-wrapper">
                <button type="button" class="btn-cancel" onclick="closeStatusConfirmModal()">Abort</button>
                <button type="submit" class="btn-confirm" id="btnSubmitAction">Execute</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- PAYMENT PROOF DISPLAY MODAL -->
<!-- ========================================== -->
<div id="paymentProofModal" class="system-modal-overlay">
    <div class="system-modal-box proof-modal-box">
        <h3 style="margin-bottom: 1rem;"><i class="fa-solid fa-receipt" style="color: #1e6fff; margin-right: 0.5rem;"></i> Payment Verification Proof</h3>
        <span id="proofReference" style="display: block; margin-bottom: 0.5rem; color: #8da2bb; font-size: 0.9rem; font-family: monospace;"></span>
        <div class="proof-image-container">
            <img id="proofImageElement" src="" alt="Payment Verification Receipt">
        </div>
        <div class="modal-actions-wrapper">
            <button type="button" class="btn-cancel" onclick="closeProofModal()" style="width: 100%;">Close Preview</button>
        </div>
    </div>
</div>

<!-- ========================================== -->
<!-- MODAL & RESPONSIVE CUSTOM COMPONENT STYLES -->
<!-- ========================================== -->
<style>
/* Table Wrapper for Horizontal Scroll Safety */
.table-responsive-wrapper {
    width: 100%;
    overflow-x: auto;
    -webkit-overflow-scrolling: touch;
}

.system-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(4, 7, 13, 0.85);
    backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    box-sizing: border-box;
}

.system-modal-box {
    background: #0b121f;
    border: 1px solid #1c2e4a;
    border-radius: 8px;
    width: 100%;
    max-width: 460px;
    padding: 1.8rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    animation: modalFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
    max-height: 100vh;
    overflow-y: auto;
}

.instruction-box {
    background: rgba(46, 213, 115, 0.05);
    border: 1px solid rgba(46, 213, 115, 0.25);
    padding: 0.85rem;
    border-radius: 6px;
    text-align: left;
    margin: 1rem 0 1.2rem 0;
}

.system-modal-box h3 {
    color: #e2eafc;
    margin-bottom: 0.2rem;
    font-size: 1.2rem;
}

.modal-subtext {
    display: block;
    color: #8da2bb;
    font-size: 0.8rem;
    font-family: monospace;
}

.modal-actions-wrapper {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.btn-cancel {
    background: transparent;
    border: 1px solid #1b2a47;
    color: #8da2bb;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    flex: 1;
}

.btn-confirm {
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    font-weight: 700;
    cursor: pointer;
    flex: 1;
}

.btn-cancel {
    background: transparent;
    border: 1px solid #1b2a47;
    color: #8da2bb;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    flex: 1;
}

.btn-confirm {
    border: none;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    font-weight: 700;
    cursor: pointer;
    flex: 1;
}

/* User Cancel Action Button */
.btn-action-cancel {
    background: rgba(255, 74, 74, 0.1);
    border: 1px solid rgba(255, 74, 74, 0.25);
    color: #ff4a4a;
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    font-size: 0.8rem;
    transition: all 0.2s ease;
}

.btn-action-cancel:hover {
    background: rgba(255, 74, 74, 0.22);
    border-color: #ff4a4a;
}

/* Rejection Reason Button */
.btn-reason {
    background: rgba(255, 74, 74, 0.12);
    border: 1px solid rgba(255, 74, 74, 0.3);
    color: #ff4a4a;
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    font-size: 0.8rem;
}

.btn-reason:hover {
    background: rgba(255, 74, 74, 0.22);
}

/* Modal Content Formatting */
.reason-modal-box {
    max-width: 460px;
}

.reason-content-box {
    background: #060b13;
    border: 1px solid #1c2e4a;
    border-left: 3px solid #ff4a4a;
    border-radius: 6px;
    padding: 1rem;
    text-align: left;
    margin-bottom: 1.5rem;
    max-height: 200px;
    overflow-y: auto;
}

.reason-box-label {
    display: block;
    font-size: 0.75rem;
    font-weight: 700;
    color: #5f758e;
    text-transform: uppercase;
    letter-spacing: 0.5px;
    margin-bottom: 0.4rem;
}

#reasonModalTextContent {
    color: #e2eafc;
    font-size: 0.9rem;
    line-height: 1.5;
    margin: 0;
    word-break: break-word;
    white-space: pre-wrap;
}

@keyframes modalFadeIn {
    from { opacity: 0; transform: scale(0.95); }
    to { opacity: 1; transform: scale(1); }
}

/* Mobile Adjustments */
@media screen and (max-width: 768px) {
    .system-modal-box {
        padding: 1.25rem;
        width: 95%;
    }

    .table-header-block h2 {
        font-size: 1.2rem;
    }
}

@media screen and (max-width: 480px) {
    .modal-actions-wrapper {
        flex-direction: column-reverse;
    }

    .btn-cancel, .btn-confirm {
        width: 100%;
    }
}

/* Action Buttons Styling */
.action-buttons-group {
    display: inline-flex;
    flex-wrap: wrap;
    gap: 6px;
    justify-content: flex-end;
}

.btn-action {
    padding: 0.4rem 0.8rem;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    font-size: 0.8rem;
    border: none;
    transition: transform 0.1s ease, opacity 0.2s ease;
}

.btn-action:active {
    transform: scale(0.97);
}

.btn-proof {
    background: rgba(30, 111, 255, 0.15);
    border: 1px solid #1e6fff;
    color: #1e6fff;
}

.btn-approve {
    background: #2ed573;
    color: #060b13;
    font-weight: 700;
}

.btn-decline {
    background: rgba(255, 74, 74, 0.1);
    border: 1px solid #ff4a4a;
    color: #ff4a4a;
}

.btn-complete-trans {
    background: #1e6fff;
    color: #fff;
    font-weight: 700;
}

.btn-delete-trans {
    background: #ff4a4a;
    color: #fff;
    font-weight: 700;
}

.btn-mark-complete {
    background: #2ed573;
    color: #060b13;
    font-weight: 700;
}

.no-actions-text {
    font-size: 0.8rem;
    color: #5f758e;
    font-style: italic;
}

/* System Modal Base Styles */
.system-modal-overlay {
    display: none;
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(4, 7, 13, 0.85);
    backdrop-filter: blur(4px);
    z-index: 9999;
    align-items: center;
    justify-content: center;
    padding: 1rem;
    box-sizing: border-box;
}

.system-modal-box {
    background: #0b121f;
    border: 1px solid #1c2e4a;
    border-radius: 8px;
    width: 100%;
    max-width: 440px;
    padding: 2rem;
    text-align: center;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.5);
    animation: modalFadeIn 0.2s cubic-bezier(0.16, 1, 0.3, 1);
    box-sizing: border-box;
}

.proof-modal-box {
    max-width: 520px;
}

.proof-image-container {
    background: #060b13;
    border: 1px solid #1c2e4a;
    border-radius: 8px;
    padding: 0.5rem;
    margin-bottom: 1.5rem;
    max-height: 60vh;
    overflow-y: auto;
}

.proof-image-container img {
    width: 100%;
    height: auto;
    border-radius: 6px;
    display: block;
}

.modal-warn-icon {
    font-size: 2.5rem;
    margin-bottom: 1rem;
}

.system-modal-box h3 {
    color: #e2eafc;
    margin-bottom: 0.5rem;
    font-size: 1.25rem;
}

.system-modal-box p {
    color: #8da2bb;
    font-size: 0.95rem;
    line-height: 1.4;
    margin-bottom: 0.5rem;
}

.modal-subtext {
    display: block;
    color: #5f758e;
    font-size: 0.75rem;
    margin-bottom: 1.5rem;
}

.modal-actions-wrapper {
    display: flex;
    gap: 10px;
    justify-content: center;
}

.btn-cancel {
    background: transparent;
    border: 1px solid #1b2a47;
    color: #8da2bb;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    font-weight: 600;
    cursor: pointer;
    flex: 1;
    transition: background 0.2s;
}

.btn-cancel:hover {
    background: rgba(27, 42, 71, 0.3);
}

.btn-confirm {
    border: none;
    color: #060b13;
    padding: 0.6rem 1.2rem;
    border-radius: 4px;
    font-weight: 700;
    cursor: pointer;
    flex: 1;
    transition: opacity 0.2s;
}

.btn-confirm:hover {
    opacity: 0.95;
}

@keyframes modalFadeIn {
    from {
        opacity: 0;
        transform: scale(0.95);
    }
    to {
        opacity: 1;
        transform: scale(1);
    }
}

/* MOBILE RESPONSIVE ADAPTATIONS (<768px) */
@media screen and (max-width: 768px) {
    .responsive-booking-table, 
    .responsive-booking-table thead, 
    .responsive-booking-table tbody, 
    .responsive-booking-table th, 
    .responsive-booking-table td, 
    .responsive-booking-table tr {
        display: block;
    }

    .responsive-booking-table thead tr {
        position: absolute;
        top: -9999px;
        left: -9999px;
    }

    .responsive-booking-table tr {
        background: #0b121f;
        border: 1px solid #1c2e4a;
        border-radius: 8px;
        margin-bottom: 1rem;
        padding: 0.75rem;
    }

    .responsive-booking-table td {
        border: none;
        position: relative;
        padding: 0.6rem 0;
        padding-left: 45%;
        text-align: right !important;
        border-bottom: 1px dashed rgba(28, 46, 74, 0.5);
    }

    .responsive-booking-table td:last-child {
        border-bottom: none;
        padding-bottom: 0.2rem;
    }

    .responsive-booking-table td::before {
        content: attr(data-label);
        position: absolute;
        left: 0;
        width: 40%;
        padding-right: 10px;
        white-space: nowrap;
        text-align: left;
        font-weight: 600;
        font-size: 0.75rem;
        color: #5f758e;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .action-buttons-group {
        width: 100%;
        justify-content: flex-end;
    }

    .btn-action {
        width: 100%;
        padding: 0.6rem;
        margin-top: 0.2rem;
    }

    .modal-actions-wrapper {
        flex-direction: column;
    }

    .system-modal-box {
        padding: 1.5rem 1rem;
    }
}
</style>

<!-- ========================================== -->
<!-- INTERACTION CONTROLLER SCRIPT -->
<!-- ========================================== -->
<script>
function openStatusConfirmModal(bookingId, actionType, carName, clientName, paymentMethod = '') {
    const modal = document.getElementById('statusConfirmModal');
    const formAction = document.getElementById('statusActionForm');
    const formId = document.getElementById('formBookingId');
    
    const paymentDetailsContainer = document.getElementById('paymentDetailsContainer');
    const paymentDetailsInput = document.getElementById('paymentDetailsInput');
    const paymentDetailsLabel = document.getElementById('paymentDetailsLabel');
    
    const rejectionContainer = document.getElementById('rejectionContainer');
    const rejectionInput = document.getElementById('rejectionReasonInput');
    
    const iconDiv = document.getElementById('modalActionIcon');
    const titleText = document.getElementById('modalTitle');
    const descText = document.getElementById('modalDescription');
    const subtextText = document.getElementById('modalSubtext');
    const submitBtn = document.getElementById('btnSubmitAction');

    formId.value = bookingId;
    
    // Reset inputs state
    paymentDetailsContainer.style.display = 'none';
    paymentDetailsInput.required = false;
    rejectionContainer.style.display = 'none';
    rejectionInput.required = false;

    if (actionType === 'approve') {
        formAction.action = '<?= APP_URL ?>/api/status/approve-status';
        iconDiv.innerHTML = '<i class="fa-solid fa-circle-check"></i>';
        iconDiv.style.color = '#2ed573';
        titleText.textContent = "Approve Rental Reservation";
        descText.innerHTML = `Approve booking for <strong>${clientName}</strong> (${carName})?`;
        subtextText.textContent = "Provide payment details for the selected method (" + paymentMethod + ").";
        
        paymentDetailsContainer.style.display = 'block';
        paymentDetailsInput.required = true;
        
        // Dynamically update placeholder & label based on payment method
        if (paymentMethod === 'GCash') {
            paymentDetailsLabel.innerHTML = 'GCash Account / Instructions <span style="color:#2ed573;">*</span>';
            paymentDetailsInput.placeholder = 'e.g., GCash Name: Admin, Number: 09123456789. Send receipt via chat.';
        } else if (paymentMethod === 'Bank Transfer') {
            paymentDetailsLabel.innerHTML = 'Bank Account / Instructions <span style="color:#2ed573;">*</span>';
            paymentDetailsInput.placeholder = 'e.g., BDO Account: 1234-5678-90, Name: Veloce Rentals.';
        } else if (paymentMethod === 'Maya') {
            paymentDetailsLabel.innerHTML = 'Maya Account / Instructions <span style="color:#2ed573;">*</span>';
            paymentDetailsInput.placeholder = 'e.g., Maya Name: Admin, Number: 09123456789. Send receipt via chat.';
        } else {
            paymentDetailsLabel.innerHTML = 'Payment / Collection Instructions <span style="color:#2ed573;">*</span>';
            paymentDetailsInput.placeholder = 'e.g., Please pay in cash upon picking up the vehicle at our office.';
        }

        submitBtn.style.background = '#2ed573';
        submitBtn.style.color = '#060b13';
        submitBtn.textContent = "Approve & Send Instructions";

    } else if (actionType === 'decline') {
        formAction.action = '<?= APP_URL ?>/api/status/decline-status';
        iconDiv.innerHTML = '<i class="fa-solid fa-circle-xmark"></i>';
        iconDiv.style.color = '#ff4a4a';
        titleText.textContent = "Decline Rental Request";
        descText.innerHTML = `Reject booking submission from <strong>${clientName}</strong>?`;
        subtextText.textContent = "Please specify a reason for declining below.";
        
        rejectionContainer.style.display = 'block';
        rejectionInput.required = true;

        submitBtn.style.background = '#ff4a4a';
        submitBtn.style.color = '#ffffff';
        submitBtn.textContent = "Decline Reservation";

    } else if (actionType === 'active') {
        formAction.action = '<?= APP_URL ?>/api/status/active-status';
        iconDiv.innerHTML = '<i class="fa-solid fa-file-invoice-dollar"></i>';
        iconDiv.style.color = '#1e6fff';
        titleText.textContent = "Complete Transaction";
        descText.innerHTML = `Verify payment and mark transaction complete for <strong>${clientName}</strong>?`;
        subtextText.textContent = "Transitions booking state to Active (Vehicle in-use/reserved).";
        
        submitBtn.style.background = '#1e6fff';
        submitBtn.style.color = '#ffffff';
        submitBtn.textContent = "Confirm Active State";

    } else if (actionType === 'complete') {
        formAction.action = '<?= APP_URL ?>/api/status/complete-status';
        iconDiv.innerHTML = '<i class="fa-solid fa-flag-checkered"></i>';
        iconDiv.style.color = '#2ed573';
        titleText.textContent = "Mark Rental Complete";
        descText.innerHTML = `Confirm safe vehicle return for <strong>${carName}</strong> by <strong>${clientName}</strong>?`;
        subtextText.textContent = "Restores vehicle status back to 'Available'.";
        
        submitBtn.style.background = '#2ed573';
        submitBtn.style.color = '#060b13';
        submitBtn.textContent = "Complete Journey";

    } else if (actionType === 'deleted') {
        formAction.action = '<?= APP_URL ?>/api/status/delete-status';
        iconDiv.innerHTML = '<i class="fa-solid fa-circle-xmark"></i>';
        iconDiv.style.color = '#ff4a4a';
        titleText.textContent = "Delete Rental Request";
        descText.innerHTML = `Delete booking Request for <strong>${carName}</strong> by <strong>${clientName}</strong>?`;
        subtextText.textContent = "Please specify a reason for DELETING below.";
        
        rejectionContainer.style.display = 'block';
        rejectionInput.required = true;

        submitBtn.style.background = '#ff4a4a';
        submitBtn.style.color = '#ffffff';
        submitBtn.textContent = "Delete Reservation Request";
    }

    modal.style.display = 'flex';
}

function closeStatusConfirmModal() {
    document.getElementById('statusConfirmModal').style.display = 'none';
}

function openProofModal(imageUrl, reference) {
    document.getElementById('proofImageElement').src = imageUrl;
    document.getElementById('proofReference').textContent = `Reference: ${reference}`;
    document.getElementById('paymentProofModal').style.display = 'flex';
}

function closeProofModal() {
    document.getElementById('paymentProofModal').style.display = 'none';
}

function openReasonModal(carName, reasonText) {
    document.getElementById('reasonModalSubHeader').innerHTML = `Booking for <strong>${carName}</strong>`;
    document.getElementById('reasonModalTextContent').textContent = reasonText || 'No detailed reason was logged.';
    document.getElementById('rejectionReasonModal').style.display = 'flex';
}

function closeReasonModal() {
    document.getElementById('rejectionReasonModal').style.display = 'none';
}


// Background blur clicking dismiss protection 
window.onclick = function(event) {
    const statusModal = document.getElementById('statusConfirmModal');
    const proofModal = document.getElementById('paymentProofModal');
    
    if (event.target === statusModal) {
        closeStatusConfirmModal();
    }
    if (event.target === proofModal) {
        closeProofModal();
    }
}
</script>

<?php renderDashboardFooter(); ?>