<style>
.document-author-card {
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 12px;
    padding: 22px;
    margin-bottom: 18px;
}

.document-author-header {
    display: flex;
    align-items: center;
    justify-content: space-between;
    gap: 12px;
    margin-bottom: 20px;
}

.document-author-header strong {
    color: #1a2e5a;
    font-size: 15px;
}

.document-author-card .document-field {
    margin-bottom: 16px;
}

.document-author-card .document-field:last-child {
    margin-bottom: 0;
}

.document-author-error {
    display: block;
    color: #b91c1c;
    font-size: 12px;
    margin-top: 6px;
}

.document-author-actions {
    display: flex;
    justify-content: flex-start;
    margin-top: 15px;
}

.document-author-card .remove-author:disabled,
#add-author:disabled {
    opacity: .45;
    cursor: not-allowed;
}

.document-current-file {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 10px;
    margin-bottom: 18px;
    padding: 14px 16px;
    background: #f8fafc;
    border: 1px solid #e2e8f0;
    border-radius: 10px;
    color: #1e293b;
}

.document-current-file strong {
    color: #1a2e5a;
}

.document-current-file span {
    overflow-wrap: anywhere;
}

.document-current-file small {
    color: #64748b;
}

@media (max-width: 650px) {
    .document-author-card {
        padding: 14px;
    }

    .document-author-header {
        align-items: flex-start;
    }
}
</style>
