<?php
require_once '../layout/main-layout.php';

renderDashboardHeader('My Booking Operations', 'bookings', 'user');

$userId = $_SESSION['user_id'];

$bookingService = new \Backend\Services\BookingService;

$myBookings = $bookingService->getAllBookingsByUserId($userId);
?>

<?php if (isset($_SESSION['booking_success'])): ?>
    <div style="background: rgba(46, 213, 115, 0.1); border: 1px solid #2ed573; color: #2ed573; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
        <i class="fa-solid fa-circle-check"></i> <?php echo $_SESSION['booking_success']; unset($_SESSION['booking_success']); ?>
    </div>
<?php endif; ?>
<?php if (isset($_SESSION['booking_error'])): ?>
    <div style="background: rgba(255, 74, 74, 0.1); border: 1px solid #ff4a4a; color: #ff4a4a; padding: 1rem; border-radius: 8px; margin-bottom: 1.5rem; font-size: 0.9rem;">
        <i class="fa-solid fa-triangle-exclamation"></i> <?php echo $_SESSION['booking_error']; unset($_SESSION['booking_error']); ?>
    </div>
<?php endif; ?>

<div class="data-table-container">
    <div class="table-header-block">
        <h2>Live Allocation Pipeline</h2>
    </div>
    <div class="table-responsive">
        <table class="veloce-table">
            <thead>
                <tr>
                    <th>Booking Tracking ID</th>
                    <th>Asset Profile</th>
                    <th>Timeline Window</th>
                    <th>Invoice Investment</th>
                    <th>Payment Method</th>
                    <th>Live Status</th>
                    <th style="text-align: right;">Action Details / Operations</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($myBookings)): ?>
                    <tr>
                        <td colspan="7" style="text-align: center; color: #5f758e; padding: 3rem 1rem;">
                            <i class="fa-solid fa-receipt fa-2x" style="display:block; margin-bottom:0.5rem; color:#1b2a47;"></i>
                            No dynamic allocations recorded for your profile yet.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($myBookings as $row): ?>
                        <tr>
                            <td style="font-family: monospace; font-size: 0.95rem; color: #8da2bb; white-space: nowrap;">
                                #VEL-<?php echo date('Y', strtotime($row['created_at'])); ?>-<?php echo str_pad($row['booking_id'], 4, '0', STR_PAD_LEFT); ?>
                            </td>
                            <td style="min-width: 160px;">
                                <strong><?php echo htmlspecialchars($row['brand'] . ' ' . $row['model']); ?></strong><br>
                                <span style="font-size: 0.75rem; color: #5f758e; text-transform: uppercase;"><?php echo htmlspecialchars($row['plate_number']); ?> • <?php echo $row['type']; ?></span>
                            </td>
                            <td style="min-width: 150px;">
                                <span style="color: #e2eafc; font-size: 0.9rem;">
                                    <?php echo date('M d', strtotime($row['pickup_date'])); ?> - <?php echo date('M d, Y', strtotime($row['return_date'])); ?>
                                </span><br>
                                <span style="font-size: 0.75rem; color: #8da2bb;"><?php echo $row['total_days']; ?> Day Allocation</span>
                            </td>
                            <td><strong style="color: #2ed573;">₱<?php echo number_format($row['total_price'], 2); ?></strong></td>
                            
                            <!-- PAYMENT METHOD -->
                            <td>
                                <span style="font-weight: 600; color: #e2eafc;"><?php echo htmlspecialchars($row['payment_method'] ?? 'N/A'); ?></span>
                            </td>

                            <!-- LIVE STATUS -->
                            <td>
                                <?php
                                $status = $row['booking_status'];
                                $paymentStatus = $row['payment_status'] ?? 'Pending';
                                $badgeClass = 'pending';
                                $displayLabel = $status;

                                if ($status === 'Approved') { 
                                    if ($paymentStatus === 'Paid') {
                                        $badgeClass = 'pending'; 
                                        $displayLabel = 'Payment Under Review'; 
                                    } elseif ($paymentStatus === 'Unpaid') {
                                        $badgeClass = 'pending'; 
                                        $displayLabel = 'Approved / Awaiting Payment'; 
                                    }
                                }
                                elseif ($status === 'Cancelled') { $badgeClass = 'unpaid'; $displayLabel = 'Cancelled / Declined'; }
                                elseif ($status === 'Completed') { $badgeClass = 'active'; $displayLabel = 'Completed & Dispatched'; }
                                ?>
                                <span class="status-badge <?php echo $badgeClass; ?>"><?php echo $displayLabel; ?></span>
                            </td>

                            <!-- ACTIONS & DETAILS -->
                            <td style="text-align: right; white-space: nowrap;">
                                <div style="display: inline-flex; gap: 6px; justify-content: flex-end; align-items: center;">
                                    <?php if ($status === 'Approved'): ?>
                                        <?php if ($paymentStatus === 'Paid'): ?>
                                            <button type="button" 
                                                    onclick='openPaymentModal(<?php echo json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)' 
                                                    style="background: rgba(30, 111, 255, 0.15); border: 1px solid #1e6fff; color: #e2eafc; padding: 0.4rem 0.8rem; border-radius: 4px; font-weight: 600; cursor: pointer; font-size: 0.8rem;">
                                                <i class="fa-solid fa-eye"></i> View Proof
                                            </button>
                                        <?php else: ?>
                                            <button type="button" 
                                                    onclick='openPaymentModal(<?php echo json_encode($row, JSON_HEX_APOS | JSON_HEX_QUOT); ?>)' 
                                                    style="background: #2ed573; border: none; color: #060b13; padding: 0.4rem 0.8rem; border-radius: 4px; font-weight: 700; cursor: pointer; font-size: 0.8rem;">
                                                <i class="fa-solid fa-upload"></i> Upload Payment
                                            </button>
                                        <?php endif; ?>

                                        <!-- Cancel Button for Approved Bookings -->
                                        <button type="button" class="btn-action-cancel" onclick="openCancelModal(<?php echo $row['booking_id']; ?>, '<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>')">
                                            <i class="fa-solid fa-ban"></i> Cancel
                                        </button>

                                    <?php elseif ($status === 'Pending'): ?>
                                        <!-- Cancel Button for Pending Bookings -->
                                        <button type="button" class="btn-action-cancel" onclick="openCancelModal(<?php echo $row['booking_id']; ?>, '<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>')">
                                            <i class="fa-solid fa-ban"></i> Cancel Booking
                                        </button>

                                    <?php elseif ($status === 'Cancelled' || $status ==='Deleted'): ?>
                                        <?php if (!empty($row['rejection_reason'])): ?>
                                            <button type="button" class="btn-action btn-reason" onclick="openReasonModal('<?php echo htmlspecialchars($row['brand'] . ' ' . $row['model'], ENT_QUOTES); ?>', '<?php echo htmlspecialchars($row['rejection_reason'], ENT_QUOTES); ?>')">
                                                <i class="fa-solid fa-circle-xmark"></i> View Reason
                                            </button>
                                        <?php else: ?>
                                            <span class="no-actions-text" style="font-size: 0.8rem; color: #5f758e;">Cancelled</span>
                                        <?php endif; ?>

                                    <?php else: ?>
                                        <span style="font-size: 0.8rem; color: #2ed573;"><i class="fa-solid fa-circle-check"></i> Ready / Paid</span>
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
<!-- CANCEL BOOKING CONFIRMATION MODAL -->
<!-- ========================================== -->
<div id="cancelBookingModal" class="system-modal-overlay">
    <div class="system-modal-box">
        <div class="modal-warn-icon" style="color: #ff4a4a; font-size: 2.2rem; margin-bottom: 0.8rem;">
            <i class="fa-solid fa-triangle-exclamation"></i>
        </div>
        <h3>Cancel Booking</h3>
        <p id="cancelModalSubHeader" style="font-size: 0.85rem; color: #8da2bb; margin-bottom: 1.2rem;"></p>
        
        <form action="<?= APP_URL ?>/api/booking/cancel" method="POST">
            <input type="hidden" name="booking_id" id="cancelModalBookingId" value="">
            
            <div class="form-group" style="text-align: left; margin-bottom: 1.2rem;">
                <label style="color: #8da2bb; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 0.3rem;">
                    Reason for Cancellation <span style="color: #8da2bb; font-weight: 400;">(Optional)</span>
                </label>
                <textarea name="cancel_reason" rows="3" placeholder="Please let us know why you are cancelling..."
                          style="width: 100%; background: #060b13; border: 1px solid #1c2e4a; color: #fff; border-radius: 6px; padding: 0.6rem; box-sizing: border-box; font-family: inherit; font-size: 0.85rem; resize: vertical;"></textarea>
            </div>

            <div class="modal-actions-wrapper">
                <button type="button" class="btn-cancel" onclick="closeCancelModal()">Keep Booking</button>
                <button type="submit" class="btn-confirm" style="background: #ff4a4a; color: #fff;">Confirm Cancel</button>
            </div>
        </form>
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
<!-- PAYMENT SUBMISSION MODAL -->
<!-- ========================================== -->
<div id="paymentModal" class="system-modal-overlay">
    <div class="system-modal-box">
        <div class="modal-header-block">
            <h3 id="modalCarTitle">Submit Payment Proof</h3>
            <span class="modal-subtext" id="modalBookingRef">#VEL-0000</span>
        </div>

        <!-- Admin Payment Instructions Alert -->
        <div class="instruction-box" id="instructionBox">
            <strong style="color: #2ed573; display: block; margin-bottom: 4px;">
                <i class="fa-solid fa-building-columns"></i> Admin Payment Instructions:
            </strong>
            <p id="adminInstructionText" style="margin: 0; color: #e2eafc; font-size: 0.85rem; white-space: pre-line;"></p>
        </div>

        <form id="paymentForm" action="<?= APP_URL ?>/api/booking/submit-payment" method="POST" enctype="multipart/form-data">
            <input type="hidden" name="booking_id" id="modalBookingId" value="">

            <div class="form-group" style="text-align: left; margin-bottom: 1rem;">
                <label style="color: #8da2bb; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 0.3rem;">
                    Payment Method
                </label>
                <input type="text" id="modalPaymentMethod" readonly 
                       style="width: 100%; background: #060b13; border: 1px solid #1c2e4a; color: #8da2bb; border-radius: 6px; padding: 0.55rem; box-sizing: border-box;" />
            </div>

            <div class="form-group" style="text-align: left; margin-bottom: 1rem;">
                <label style="color: #8da2bb; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 0.3rem;">
                    Reference / Transaction Number <span style="color:#2ed573;" id="refReqMarker">*</span>
                </label>
                <input type="text" name="reference_number" id="modalReferenceNumber" required placeholder="e.g. 10023948291"
                       style="width: 100%; background: #060b13; border: 1px solid #1c2e4a; color: #fff; border-radius: 6px; padding: 0.55rem; box-sizing: border-box;" />
            </div>

            <!-- Upload Input Group -->
            <div class="form-group" id="fileInputGroup" style="text-align: left; margin-bottom: 1.5rem;">
                <label style="color: #8da2bb; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 0.3rem;">
                    Upload Receipt / Proof Screenshot <span style="color:#2ed573;">*</span>
                </label>
                <input type="file" name="payment_proof" id="modalPaymentProof" accept="image/*" required
                       style="width: 100%; background: #060b13; border: 1px solid #1c2e4a; color: #8da2bb; border-radius: 6px; padding: 0.4rem; box-sizing: border-box;" />
            </div>

            <!-- Preview Image Group -->
            <div class="form-group" id="proofPreviewGroup" style="display: none; text-align: left; margin-bottom: 1.5rem;">
                <label style="color: #8da2bb; font-size: 0.8rem; font-weight: 600; display: block; margin-bottom: 0.3rem;">
                    Submitted Receipt Proof
                </label>
                <div style="background: #060b13; border: 1px solid #1c2e4a; border-radius: 6px; padding: 0.5rem; text-align: center;">
                    <a id="proofImageAnchor" href="#" target="_blank">
                        <img id="modalProofImg" src="" alt="Payment Receipt" style="max-width: 100%; max-height: 250px; border-radius: 4px; object-fit: contain; cursor: pointer;" />
                    </a>
                    <span style="display: block; font-size: 0.75rem; color: #5f758e; margin-top: 0.4rem;">Click image to view full resolution</span>
                </div>
            </div>

            <div class="modal-actions-wrapper">
                <button type="button" class="btn-cancel" onclick="closePaymentModal()">Close</button>
                <button type="submit" class="btn-confirm" id="btnSubmitPayment" style="background: #2ed573; color: #060b13;">Submit Payment</button>
            </div>
        </form>
    </div>
</div>

<!-- ========================================== -->
<!-- STYLES -->
<!-- ========================================== -->
<style>
.table-responsive {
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
    max-height: 90vh;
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
</style>

<!-- ========================================== -->
<!-- SCRIPT -->
<!-- ========================================== -->
<script>
const APP_URL = '<?= APP_URL ?>';

function openPaymentModal(booking) {
    const modal = document.getElementById('paymentModal');
    
    document.getElementById('modalBookingId').value = booking.booking_id;
    document.getElementById('modalBookingRef').textContent = '#VEL-' + booking.booking_id;
    document.getElementById('modalPaymentMethod').value = booking.payment_method || 'N/A';
    
    const adminInst = document.getElementById('adminInstructionText');
    adminInst.textContent = booking.payment_details ? booking.payment_details : 'No custom instructions provided by admin. Please contact support if unsure.';

    const refInput = document.getElementById('modalReferenceNumber');
    const fileInputGroup = document.getElementById('fileInputGroup');
    const proofPreviewGroup = document.getElementById('proofPreviewGroup');
    const submitBtn = document.getElementById('btnSubmitPayment');
    const modalTitle = document.getElementById('modalCarTitle');
    const refReqMarker = document.getElementById('refReqMarker');
    const proofImg = document.getElementById('modalProofImg');
    const proofAnchor = document.getElementById('proofImageAnchor');

    if (booking.payment_status === 'Paid') {
        modalTitle.textContent = 'Payment Proof Details';
        refInput.value = booking.payment_reference || '';
        refInput.readOnly = true;
        
        if (refReqMarker) refReqMarker.style.display = 'none';

        fileInputGroup.style.display = 'none';
        document.getElementById('modalPaymentProof').removeAttribute('required');
        submitBtn.style.display = 'none';

        const imagePath = APP_URL + '/data/payments/' + (booking.payment_proof || 'default-proof.png');
        proofImg.src = imagePath;
        proofAnchor.href = imagePath;
        proofPreviewGroup.style.display = 'block';

    } else {
        modalTitle.textContent = 'Submit Payment Proof - ' + booking.brand + ' ' + booking.model;
        refInput.value = '';
        refInput.readOnly = false;
        
        if (refReqMarker) refReqMarker.style.display = 'inline';

        fileInputGroup.style.display = 'block';
        document.getElementById('modalPaymentProof').setAttribute('required', 'required');
        submitBtn.style.display = 'block';

        proofPreviewGroup.style.display = 'none';
        proofImg.src = '';
    }

    modal.style.display = 'flex';
}

function closePaymentModal() {
    document.getElementById('paymentModal').style.display = 'none';
}

function openCancelModal(bookingId, carName) {
    document.getElementById('cancelModalBookingId').value = bookingId;
    document.getElementById('cancelModalSubHeader').innerHTML = `Are you sure you want to cancel your allocation for <strong>${carName}</strong>?`;
    document.getElementById('cancelBookingModal').style.display = 'flex';
    
}

function closeCancelModal() {
    document.getElementById('cancelBookingModal').style.display = 'none';
}

function openReasonModal(carName, reasonText) {
    document.getElementById('reasonModalSubHeader').innerHTML = `Booking for <strong>${carName}</strong>`;
    document.getElementById('reasonModalTextContent').textContent = reasonText || 'No detailed reason was logged.';
    document.getElementById('rejectionReasonModal').style.display = 'flex';
}

function closeReasonModal() {
    document.getElementById('rejectionReasonModal').style.display = 'none';
}

window.onclick = function(event) {
    const paymentModal = document.getElementById('paymentModal');
    const cancelModal = document.getElementById('cancelBookingModal');
    const reasonModal = document.getElementById('rejectionReasonModal');

    if (event.target === paymentModal) closePaymentModal();
    if (event.target === cancelModal) closeCancelModal();
    if (event.target === reasonModal) closeReasonModal();
};
</script>

<?php renderDashboardFooter(); ?>