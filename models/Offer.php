<?php
class Offer {
    private $db;

    public function __construct($database) {
        $this->db = $database;
    }

    public function getActiveCeramicOffers($limit) {
        $currentDate = date('Y-m-d');
        $query = "SELECT p.name, p.sale_price, o.discount_percentage, o.end_date
                 FROM offers o
                 JOIN products p ON o.product_code = p.code
                 WHERE o.start_date <= ? 
                 AND o.end_date >= ?
                 AND p.name LIKE '%cerámica%'
                 ORDER BY o.created_at DESC
                 LIMIT ?";
                 
        $stmt = $this->db->prepare($query);
        $stmt->bind_param('ssi', $currentDate, $currentDate, $limit);
        $stmt->execute();
        $result = $stmt->get_result();
        
        $offers = [];
        while ($row = $result->fetch_assoc()) {
            $offers[] = $row;
        }
        
        $stmt->close();
        return $offers;
    }
}
?>