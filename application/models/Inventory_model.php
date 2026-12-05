<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Inventory_model extends CI_Model
{
	protected $table = 'inventory_movements';

	/**
	 * Aplica el descuento de inventario de una orden.
	 * DEBE ejecutarse dentro de una transaccion abierta por el llamador.
	 * Devuelve TRUE si todo se aplico; FALSE si no hay stock suficiente.
	 */
	public function apply_for_order($order_id, $lines, $user_id = NULL)
	{
		$order = $this->db->select('inventory_applied')
			->where('id', (int) $order_id)
			->get('store_orders')->row();

		if ( ! $order)
		{
			return FALSE;
		}

		if ((int) $order->inventory_applied === 1)
		{
			return TRUE;
		}

		foreach ($lines as $line)
		{
			$product = $this->db->query(
				'SELECT id, stock_enabled, stock_qty FROM products WHERE id = ? FOR UPDATE',
				array((int) $line['product_id'])
			)->row();

			if ( ! $product)
			{
				return FALSE;
			}

			if ((int) $product->stock_enabled === 0)
			{
				continue;
			}

			$quantity = (int) $line['quantity'];
			$previous = (int) $product->stock_qty;

			if ($quantity < 1 || $previous < $quantity)
			{
				return FALSE;
			}

			$new = $previous - $quantity;

			$this->db->where('id', $product->id)->update('products', array('stock_qty' => $new));

			$this->db->insert($this->table, array(
				'product_id'   => (int) $product->id,
				'order_id'     => (int) $order_id,
				'type'         => 'salida',
				'quantity'     => $quantity,
				'previous_qty' => $previous,
				'new_qty'      => $new,
				'reason'       => 'Venta tienda',
				'created_by'   => $user_id,
			));
		}

		$this->db->where('id', (int) $order_id)->update('store_orders', array('inventory_applied' => 1));

		return TRUE;
	}

	/**
	 * Repone inventario por una devolución post venta.
	 * DEBE ejecutarse dentro de una transacción abierta por el llamador.
	 *
	 * @param int $order_id
	 * @param array $lines [['product_id' => int, 'quantity' => int], ...]
	 * @param int|null $user_id
	 * @return bool
	 */
	public function restore_for_return($order_id, $lines, $user_id = NULL, $reason = 'Devolución post venta')
	{
		foreach ((array)$lines as $line)
		{
			$product_id = isset($line['product_id']) ? (int)$line['product_id'] : 0;
			$quantity = isset($line['quantity']) ? (int)$line['quantity'] : 0;
			if ($product_id <= 0 || $quantity <= 0)
			{
				continue;
			}

			$product = $this->db->query(
				'SELECT id, stock_enabled, stock_qty FROM products WHERE id = ? FOR UPDATE',
				array($product_id)
			)->row();

			if ( ! $product || (int)$product->stock_enabled === 0)
			{
				continue;
			}

			$previous = (int)$product->stock_qty;
			$new = $previous + $quantity;

			$this->db->where('id', $product->id)->update('products', array('stock_qty' => $new));

			$this->db->insert($this->table, array(
				'product_id' => (int)$product->id,
				'order_id' => (int)$order_id,
				'type' => 'entrada',
				'quantity' => $quantity,
				'previous_qty' => $previous,
				'new_qty' => $new,
				'reason' => $reason,
				'created_by' => $user_id,
			));
		}

		return TRUE;
	}

	/**
	 * Ajusta el inventario a la baja con motivo y descripcion.
	 *
	 * @param int $productId
	 * @param int $quantity
	 * @param string $reason
	 * @param string $notes
	 * @param int|null $userId
	 * @return array
	 */
	public function adjust_out($productId, $quantity, $reason, $notes, $userId = null)
	{
		$quantity = (int)$quantity;
		if ($quantity <= 0) {
			return array('success' => false, 'error' => 'La cantidad a reducir debe ser mayor a cero.');
		}

		$this->db->trans_start();
		$product = $this->db->query(
			'SELECT id, sku, stock_enabled, stock_qty, unit_price FROM products WHERE id = ? AND country_id = ? FOR UPDATE',
			array((int)$productId, current_country_id())
		)->row();

		if (!$product) {
			$this->db->trans_rollback();
			return array('success' => false, 'error' => 'El producto no existe.');
		}
		if ((int)$product->stock_enabled !== 1) {
			$this->db->trans_rollback();
			return array('success' => false, 'error' => 'El producto no tiene control de existencias.');
		}

		$previous = (int)$product->stock_qty;
		if ($quantity > $previous) {
			$this->db->trans_rollback();
			return array('success' => false, 'error' => 'La cantidad no puede superar el inventario actual (' . $previous . ').');
		}

		$new = $previous - $quantity;
		$this->db->where('id', $product->id)->update('products', array('stock_qty' => $new));
		$this->db->insert($this->table, array(
			'product_id' => (int)$product->id,
			'order_id' => null,
			'type' => 'ajuste',
			'quantity' => $quantity,
			'previous_qty' => $previous,
			'new_qty' => $new,
			'reason' => $reason,
			'notes' => $notes,
			'unit_price' => $product->unit_price,
			'created_by' => $userId,
			'created_at' => date('Y-m-d H:i:s'),
		));
		$movementId = $this->db->insert_id();
		$this->db->trans_complete();

		if (!$this->db->trans_status()) {
			return array('success' => false, 'error' => 'No fue posible ajustar el inventario.');
		}

		return array('success' => true, 'error' => null, 'data' => array(
			'movement_id' => $movementId,
			'previous_qty' => $previous,
			'new_qty' => $new,
			'quantity' => $quantity,
		));
	}
}
