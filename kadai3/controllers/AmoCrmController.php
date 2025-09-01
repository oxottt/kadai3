<?php
// controllers/AmoCrmController.php

require_once __DIR__ . '/../config/config.php';
require_once __DIR__ . '/../models/TokenManager.php';
require_once __DIR__ . '/../utils/helpers.php';

class AmoCrmController
{
    private $config;
    private $tokenManager;
    
    public function __construct()
    {
        $this->config = require __DIR__ . '/../config/config.php';
        $this->tokenManager = new TokenManager($this->config['database']['file']);
    }
    
    public function handleFormSubmission($postData)
    {
        try {
            $validatedData = $this->validateData($postData);
            
            $accessToken = $this->tokenManager->getAccessToken();
            if (!$accessToken) {
                throw new Exception("Access token not available. Please authenticate first.");
            }
            
            $contactId = $this->findOrCreateContact($validatedData, $accessToken);
            $dealId = $this->createDeal($validatedData, $contactId, $accessToken);
            
            return [
                'success' => true,
                'contact_id' => $contactId,
                'deal_id' => $dealId,
                'message' => 'Данные успешно отправлены в amoCRM'
            ];
            
        } catch (Exception $e) {
            $this->logError($e->getMessage());
            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }
    
    private function validateData($data)
    {
        $requiredFields = ['telefon', 'otkuda', 'kuda'];
        
        foreach ($requiredFields as $field) {
            if (empty($data[$field])) {
                throw new Exception("Отсутствует обязательное поле: {$field}");
            }
        }
        
        if (isset($data['telefon'])) {
            $data['telefon'] = normalizePhone($data['telefon']);
        }
        
        return $data;
    }
    
    private function findOrCreateContact($data, $accessToken)
    {
        $contact = null;
        
        if (!empty($data['telefon'])) {
            $contact = $this->findContactByPhone($data['telefon'], $accessToken);
        }
        
        if (!$contact && !empty($data['email'])) {
            $contact = $this->findContactByEmail($data['email'], $accessToken);
        }
        
        if (!$contact) {
            return $this->createContact($data, $accessToken);
        }
        
        return $this->updateContact($contact['id'], $data, $accessToken);
    }
    
    private function createDeal($data, $contactId, $accessToken)
    {
        $dealData = [
            'name' => 'Заявка на перевозку из ' . $data['otkuda'] . ' в ' . $data['kuda'],
            'custom_fields_values' => []
        ];
        
        $this->addCustomField($dealData, $this->config['custom_fields']['deal']['vidperevozki'], $data['vidperevozki'] ?? '');
        $this->addCustomField($dealData, $this->config['custom_fields']['deal']['otkuda'], $data['otkuda']);
        $this->addCustomField($dealData, $this->config['custom_fields']['deal']['kuda'], $data['kuda']);
        
        if (!empty($data['kolichestvo_mest'])) {
            $this->addCustomField($dealData, $this->config['custom_fields']['deal']['kolichestvo_mest'], $data['kolichestvo_mest']);
        }
        
        if (!empty($data['ves'])) {
            $this->addCustomField($dealData, $this->config['custom_fields']['deal']['ves'], $data['ves']);
        }
        
        if (!empty($data['poroda'])) {
            $this->addCustomField($dealData, $this->config['custom_fields']['deal']['poroda'], $data['poroda']);
        }
        
        $dealData['_embedded']['contacts'][0] = [
            'id' => $contactId,
            'is_main' => true
        ];
        
        $response = $this->sendRequest('/api/v4/leads', 'POST', [$dealData], $accessToken);
        return $response['_embedded']['leads'][0]['id'];
    }
    
    private function createContact($data, $accessToken)
    {
        $contactData = [
            'name' => 'Клиент ' . ($data['telefon'] ?? ''),
            'custom_fields_values' => []
        ];
        
        if (!empty($data['telefon'])) {
            $this->addCustomField($contactData, $this->config['custom_fields']['contact']['telefon'], $data['telefon'], 'WORK');
        }
        
        if (!empty($data['email'])) {
            $this->addCustomField($contactData, $this->config['custom_fields']['contact']['email'], $data['email'], 'WORK');
        }
        
        $response = $this->sendRequest('/api/v4/contacts', 'POST', [$contactData], $accessToken);
        return $response['_embedded']['contacts'][0]['id'];
    }
    
    private function updateContact($contactId, $data, $accessToken)
    {
        $updateData = [
            'id' => $contactId,
            'custom_fields_values' => []
        ];
        
        if (!empty($data['telefon'])) {
            $this->addCustomField($updateData, $this->config['custom_fields']['contact']['telefon'], $data['telefon'], 'WORK');
        }
        
        if (!empty($data['email'])) {
            $this->addCustomField($updateData, $this->config['custom_fields']['contact']['email'], $data['email'], 'WORK');
        }
        
        $this->sendRequest('/api/v4/contacts', 'PATCH', [$updateData], $accessToken);
        return $contactId;
    }
    
    private function findContactByPhone($phone, $accessToken)
    {
        $query = urlencode(normalizePhone($phone));
        $response = $this->sendRequest("/api/v4/contacts?query={$query}", 'GET', null, $accessToken);
        
        foreach ($response['_embedded']['contacts'] as $contact) {
            if (isset($contact['custom_fields_values'])) {
                foreach ($contact['custom_fields_values'] as $field) {
                    if ($field['field_id'] == $this->config['custom_fields']['contact']['telefon']) {
                        foreach ($field['values'] as $value) {
                            if (normalizePhone($value['value']) === $query) {
                                return $contact;
                            }
                        }
                    }
                }
            }
        }
        
        return null;
    }
    
    private function findContactByEmail($email, $accessToken)
    {
        $query = urlencode($email);
        $response = $this->sendRequest("/api/v4/contacts?query={$query}", 'GET', null, $accessToken);
        
        foreach ($response['_embedded']['contacts'] as $contact) {
            if (isset($contact['custom_fields_values'])) {
                foreach ($contact['custom_fields_values'] as $field) {
                    if ($field['field_id'] == $this->config['custom_fields']['contact']['email']) {
                        foreach ($field['values'] as $value) {
                            if ($value['value'] === $email) {
                                return $contact;
                            }
                        }
                    }
                }
            }
        }
        
        return null;
    }
    
    private function addCustomField(&$entity, $fieldId, $value, $enumCode = null)
    {
        if (!empty($value)) {
            $field = [
                'field_id' => $fieldId,
                'values' => [['value' => $value]]
            ];
            
            if ($enumCode) {
                $field['values'][0]['enum_code'] = $enumCode;
            }
            
            $entity['custom_fields_values'][] = $field;
        }
    }
    
    private function sendRequest($endpoint, $method = 'GET', $data = null, $accessToken)
    {
        $url = "https://{$this->config['amoCRM']['subdomain']}.amocrm.ru{$endpoint}";
        
        $headers = [
            'Authorization: Bearer ' . $accessToken,
            'Content-Type: application/json'
        ];
        
        $ch = curl_init();
        curl_setopt($ch, CURLOPT_URL, $url);
        curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
        curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, false);
        
        if ($method === 'POST') {
            curl_setopt($ch, CURLOPT_POST, true);
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        } elseif ($method === 'PATCH') {
            curl_setopt($ch, CURLOPT_CUSTOMREQUEST, 'PATCH');
            curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($data));
        }
        
        $response = curl_exec($ch);
        $httpCode = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        
        if (curl_error($ch)) {
            throw new Exception("CURL Error: " . curl_error($ch));
        }
        
        curl_close($ch);
        
        $decodedResponse = json_decode($response, true);
        
        if ($httpCode >= 400) {
            throw new Exception("API Error: HTTP {$httpCode} - " . $response);
        }
        
        return $decodedResponse;
    }
    
    private function logError($message)
    {
        $logFile = __DIR__ . '/../logs/error.log';
        $timestamp = date('Y-m-d H:i:s');
        file_put_contents($logFile, "[{$timestamp}] {$message}\n", FILE_APPEND);
    }
}
